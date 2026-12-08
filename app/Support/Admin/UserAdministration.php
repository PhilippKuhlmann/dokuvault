<?php

namespace App\Support\Admin;

use App\Models\Role;
use App\Models\User;
use App\Notifications\Invitation;
use App\Support\CustomerAccess;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Admin -> Benutzer: who may create, change, invite, unlock or delete whom.
 *
 * Every rule of the user admin in one place - the Livewire pages only show
 * forms and call this. Three ceilings apply to everything:
 *
 *   - a delegate hands out no role above their own rights (User::mayAssign),
 *     and manages nobody above them (User::mayManage, teams included);
 *   - a login of a customer hidden by teams does not exist (404), and one of
 *     a customer the team only reads is not theirs to touch (403): a customer
 *     login has full rights on its customer;
 *   - the demo's documented accounts stay as they are.
 */
class UserAdministration
{
    public function __construct(private readonly User $actor) {}

    /** @return Collection<int, Role> */
    public function assignableRoles(): Collection
    {
        return Role::with('permissions')->orderBy('name')->get()
            ->filter(fn (Role $role) => $this->actor->mayAssign($role))
            ->values();
    }

    /**
     * Rules of the form. The password follows the same rule as in one's own
     * profile; when inviting there is none - the user sets it themselves.
     */
    public static function rules(bool $creating, bool $invite): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'password' => $creating && ! $invite ? ['required', Password::defaults()] : ['nullable', Password::defaults()],
            // Without an address the invitation can go nowhere.
            'email' => [$invite ? 'required' : 'nullable', 'email', 'max:255'],
            'role_id' => ['required', Rule::exists('roles', 'id')->whereNull('deleted_at')],
            // A customer that exists and is not in the trash.
            'customer_id' => ['nullable', Rule::exists('customers', 'id')->whereNull('deleted_at')],
            'two_factor_required' => ['boolean'],
            'deactivated' => ['boolean'],
        ];
    }

    /** May the actor open and change this user at all? */
    public function authorizeManage(User $user): void
    {
        $this->onlyWritable($user->customer_id);
        abort_unless($this->actor->mayManage($user), 403);
    }

    /**
     * The new account. Sending the invitation is a step of its own (invite):
     * when the mail fails, the account is there all the same and the
     * invitation can go again from its page.
     *
     * @param  array<string, mixed>  $data  validated against rules()
     */
    public function create(array $data, bool $invite): User
    {
        $this->onlyWritable($data['customer_id'] ?? null);
        $this->authorizeRole($data['role_id']);

        // Whoever is invited gets a password nobody knows - not even the
        // administrator. The column is NOT NULL, and an empty one would be an
        // account to sit down in if a check somewhere were sloppy.
        $data['password'] = Hash::make($invite ? Str::random(64) : $data['password']);
        unset($data['deactivated']);

        // refresh(): the database defaults (auth_source "local") are not on a fresh model.
        return User::create($data)->refresh();
    }

    /** @param  array<string, mixed>  $data  validated against rules() */
    public function update(User $user, array $data): void
    {
        $this->authorizeManage($user);
        $this->onlyWritable($data['customer_id'] ?? null);
        $this->authorizeRole($data['role_id']);
        $this->notDemo($user);

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Not on oneself: whoever locks their own account falls out of their
        // session on the next call - and cannot sign in to undo it.
        $lock = (bool) ($data['deactivated'] ?? false);
        unset($data['deactivated']);
        if ($lock && $user->is($this->actor)) {
            throw ValidationException::withMessages(['deactivated' => __('Den eigenen Zugang können Sie nicht sperren.')]);
        }
        // A locked account keeps its time: "since when" does not start over on every save.
        $data['deactivated_at'] = $lock ? ($user->deactivated_at ?? now()) : null;

        // A directory account: name, username, password, role and customer
        // belong to the directory and are set on every sign-in. Locking and
        // the second factor are DokuVault's own.
        if ($user->auth_source !== 'local') {
            $data = array_intersect_key($data, ['deactivated_at' => true, 'two_factor_required' => true]);
        }

        $user->update($data);
    }

    /**
     * Send the invitation (again) - the mail landed in spam, the link
     * expired. Synchronous on purpose: the administrator learns at once
     * whether it went out, not the user three days later.
     */
    public function invite(User $user): void
    {
        $this->authorizeManage($user);

        // An invitation sets a DokuVault password - a directory account signs in with the directory's.
        if ($user->auth_source !== 'local') {
            throw ValidationException::withMessages(['invitation' => __('AD-Konten bekommen keine Einladung – sie melden sich mit ihrem AD-Konto an.')]);
        }
        if (! $user->email) {
            throw ValidationException::withMessages(['invitation' => __('Ohne E-Mail-Adresse lässt sich keine Einladung verschicken.')]);
        }

        try {
            $user->notify(new Invitation(PasswordBroker::broker('invitation')->createToken($user)));
            // saveQuietly: a sent invitation is no change worth a log entry.
            $user->forceFill(['invited_at' => now()])->saveQuietly();
        } catch (Throwable $error) {
            report($error);

            throw ValidationException::withMessages(['invitation' => __('Die Einladung konnte nicht verschickt werden. Stimmen die Mail-Einstellungen?')]);
        }
    }

    /** Switch off the second factor - a lost phone. The log records who did it. */
    public function resetTwoFactor(User $user): void
    {
        $this->authorizeManage($user);
        $this->notDemo($user);

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        activity()
            ->event('zweite_stufe')
            ->performedOn($user)
            ->causedBy($this->actor)
            ->withProperties(['objekt' => $user->name])
            ->log('Zweite Stufe zurückgesetzt');
    }

    /**
     * Remove all passkeys of a user - a lost or replaced device. Signing in
     * then needs the password again (and the one-time code, if set up).
     */
    public function removePasskeys(User $user): void
    {
        $this->authorizeManage($user);
        $this->notDemo($user);

        $count = $user->passkeys()->delete();

        activity()
            ->event('passkey')
            ->performedOn($user)
            ->causedBy($this->actor)
            ->withProperties(['objekt' => $user->name, 'anzahl' => $count])
            ->log('Passkeys entfernt');
    }

    public function delete(User $user): void
    {
        $this->authorizeManage($user);
        // Nobody removes themselves - they would stand at a sign-in without an account.
        abort_if($user->is($this->actor), 403);

        if ($user->isDemoProtected()) {
            throw ValidationException::withMessages(['demo' => __('Dieser Zugang gehört zur Demo und lässt sich nicht löschen. Selbst angelegte Benutzer schon.')]);
        }

        $user->delete();
    }

    /** @var array<int, bool> user id => may open, for the rows of one list */
    private array $mayOpen = [];

    /**
     * Before a page of the list: the team levels of every row and the
     * actor's level on every customer, in two queries - not two per row.
     *
     * @param  Collection<int, User>  $users
     */
    public function prime(Collection $users): void
    {
        if (! CustomerAccess::anyAssigned()) {
            return;
        }

        CustomerAccess::primeTeamLevels([...$users->whereNull('customer_id')->pluck('id'), $this->actor->getKey()]);
        CustomerAccess::primeLevels($this->actor, $users->pluck('customer_id')->filter());
    }

    /** May the actor open this one (the same checks, without throwing)? */
    public function mayOpen(User $user): bool
    {
        return $this->mayOpen[$user->getKey()] ??= (! $user->customer_id || CustomerAccess::canWrite($this->actor, $user->customer_id))
            && $this->actor->mayManage($user);
    }

    /** May the actor delete this one from the list? */
    public function mayDelete(User $user): bool
    {
        return ! $user->is($this->actor) && $this->mayOpen($user);
    }

    private function authorizeRole(int|string $roleId): void
    {
        abort_unless($this->actor->mayAssign(Role::with('permissions')->findOrFail($roleId)), 403);
    }

    private function notDemo(User $user): void
    {
        // The protection knows them by username: a renamed one would no
        // longer be protected, and the documented sign-in would not work.
        if ($user->isDemoProtected()) {
            throw ValidationException::withMessages(['demo' => __('Dieser Demo-Zugang ist gesperrt und lässt sich nicht ändern.')]);
        }
    }

    /**
     * A login of a customer hidden by teams does not exist for this admin
     * (404); one of a customer the team only reads is not theirs (403) - a
     * customer login has full rights on its customer, handing one out would
     * lift "read" to full.
     */
    private function onlyWritable(?int $customerId): void
    {
        if ($customerId === null) {
            return;
        }

        abort_unless(CustomerAccess::canSee($this->actor, $customerId), 404);
        CustomerAccess::assertWritable($customerId);
    }
}

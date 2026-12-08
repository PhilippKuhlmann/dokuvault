<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Customer;
use App\Models\User;
use App\Support\Admin\UserAdministration;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Admin -> Benutzer: create one, or change, invite, unlock or delete one.
 * Every rule lives in UserAdministration; this page only holds the form.
 */
class UserForm extends Component
{
    use AdminArea;

    /** The user being edited - null when creating. */
    #[Locked]
    public ?int $userId = null;

    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public $role_id = '';

    public $customer_id = '';

    public bool $two_factor_required = false;

    public bool $deactivated = false;

    /** Creating only: the user sets their password themselves through a link. */
    public bool $invite = false;

    protected function adminPermission(): string
    {
        return 'admin_user';
    }

    public function mount(?User $user = null): void
    {
        if (! $user?->exists) {
            return;
        }

        $this->admin()->authorizeManage($user);

        $this->userId = $user->id;
        $this->fill([
            'name' => $user->name,
            'username' => $user->username,
            'email' => (string) $user->email,
            'role_id' => (string) $user->role_id,
            'customer_id' => (string) $user->customer_id,
            'two_factor_required' => (bool) $user->two_factor_required,
            'deactivated' => $user->isDisabled(),
        ]);
    }

    public function save()
    {
        $data = $this->validate(
            UserAdministration::rules(creating: ! $this->userId, invite: ! $this->userId && $this->invite),
            [],
            ['name' => __('Name'), 'username' => __('Benutzername'), 'password' => __('Passwort'), 'email' => __('E-Mail'), 'role_id' => __('Rolle'), 'customer_id' => __('Kunde')],
        );
        $data['customer_id'] = $data['customer_id'] ?: null;
        $data['email'] = $data['email'] ?: null;

        if ($this->userId) {
            $this->admin()->update($this->user(), $data);
            session()->flash('success', __('Benutzer gespeichert.'));

            return $this->redirectRoute('admin.user.index');
        }

        $user = $this->admin()->create($data, $this->invite);

        if (! $this->invite) {
            session()->flash('success', __('Benutzer angelegt.'));

            return $this->redirectRoute('admin.user.index');
        }

        // The account is there either way; a failed mail is shown on its page, to send again from there.
        try {
            $this->admin()->invite($user);
            session()->flash('success', __('Einladung verschickt an').' '.$user->email);

            return $this->redirectRoute('admin.user.index');
        } catch (ValidationException $error) {
            session()->flash('invitation', collect($error->errors())->flatten()->first());

            return $this->redirectRoute('admin.user.edit', $user);
        }
    }

    public function sendInvitation(): void
    {
        $user = $this->user();
        $this->admin()->invite($user);

        $this->dispatch('notice', text: __('Einladung verschickt an').' '.$user->email);
    }

    public function resetTwoFactor(): void
    {
        $this->admin()->resetTwoFactor($this->user());

        $this->dispatch('notice', text: __('Zweite Stufe zurückgesetzt.'));
    }

    public function removePasskeys(): void
    {
        $this->admin()->removePasskeys($this->user());

        $this->dispatch('notice', text: __('Passkeys entfernt.'));
    }

    public function delete()
    {
        $this->admin()->delete($this->user());
        session()->flash('success', __('Benutzer gelöscht.'));

        return $this->redirectRoute('admin.user.index');
    }

    private function admin(): UserAdministration
    {
        return new UserAdministration(auth()->user());
    }

    /** Fetched anew on every request: who may manage whom can have changed since the page opened. */
    private function user(): User
    {
        $user = User::findOrFail($this->userId);
        $this->admin()->authorizeManage($user);

        return $user;
    }

    public function render()
    {
        $user = $this->userId ? User::with('teams')->findOrFail($this->userId) : null;

        return view('livewire.admin.user-form', [
            'user' => $user,
            'roles' => $this->admin()->assignableRoles(),
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
        ])->layout('layouts.admin.app');
    }
}

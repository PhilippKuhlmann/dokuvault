<?php

namespace App\Http\Controllers;

use App\Models\Passkey;
use App\Models\User;
use App\Notifications\PasskeyAdded;
use App\Notifications\TwoFactorCode;
use App\Support\Directory\DirectoryLogin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Spatie\LaravelPasskeys\Actions\GeneratePasskeyRegisterOptionsAction;
use Spatie\LaravelPasskeys\Actions\StorePasskeyAction;
use Spatie\LaravelPasskeys\Support\Config;
use Throwable;

/**
 * Passkeys in the own profile: add and remove, see docs/adr/0016.
 *
 * Adding needs the current password - a passkey is a lasting way in, and a
 * session left open on a borrowed screen must not be enough to create one.
 *
 * When the passkey would become the account's required second factor, the
 * code from a mail is needed as well (as for the one-time code): whoever
 * knows only the password could otherwise add their own passkey, and from
 * then on the owner's password alone would be refused - locked out.
 */
class PasskeyController extends Controller
{
    /** The registration under way: options, name, and until when it holds. */
    public const PENDING = 'passkey.einrichtung';

    /** The mail code for this registration: its hash and until when it holds. */
    public const MAILCODE = 'passkey.mailcode';

    private const MINUTES = 15;

    /** Sends the mail code, when this registration needs one. */
    public function code(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isDemoProtected() || ! $user->addingPasskeyNeedsMailCode()) {
            return $this->back();
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $user->notify(new TwoFactorCode($code));
        } catch (Throwable $error) {
            report($error);

            return $this->back()->withErrors(['mail_code' => __('Die Mail mit dem Bestätigungscode ließ sich nicht senden. Bitte wenden Sie sich an Ihre Administration.')], 'passkeys');
        }

        $request->session()->put(self::MAILCODE, [
            'hash' => $this->hash($code),
            'bis' => now()->addMinutes(self::MINUTES)->timestamp,
        ]);

        return $this->back()->with('passkey-code-sent', true);
    }

    /** Checks password (and mail code) and hands the browser what it needs to create the passkey. */
    public function options(Request $request): JsonResponse|Response
    {
        $user = $request->user();

        if ($user->isDemoProtected()) {
            return $this->refuse('name', __('Dieser Demo-Zugang ist gesperrt und lässt sich nicht ändern.'));
        }

        $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string'],
            'mail_code' => ['nullable', 'string', 'max:20'],
        ]);

        if (! $this->passwordMatches($user, (string) $request->input('password'))) {
            return $this->refuse('password', __('Das Kennwort stimmt nicht.'));
        }

        if ($user->addingPasskeyNeedsMailCode() && ($error = $this->mailCodeError($request))) {
            return $this->refuse('mail_code', $error);
        }

        $options = Config::getAction('generate_passkey_register_options', GeneratePasskeyRegisterOptionsAction::class)
            ->execute($user);

        $request->session()->put(self::PENDING, [
            'options' => $options,
            'name' => trim((string) $request->input('name')),
            'bis' => now()->addMinutes(5)->timestamp,
        ]);

        return response($options, 200, ['Content-Type' => 'application/json']);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $request->validate(['credential' => ['required', 'string', 'max:65535']]);

        $pending = $request->session()->pull(self::PENDING);

        if (! is_array($pending) || $pending['bis'] < now()->timestamp || $user->isDemoProtected()) {
            return $this->refuse('passkey', __('Die Einrichtung ist abgelaufen. Bitte noch einmal beginnen.'));
        }

        try {
            $passkey = Config::getAction('store_passkey', StorePasskeyAction::class)->execute(
                $user,
                (string) $request->input('credential'),
                $pending['options'],
                Config::getRelyingPartyId(),
                ['name' => $pending['name']],
            );
        } catch (Throwable) {
            return $this->refuse('passkey', __('Der Passkey ließ sich nicht speichern. Bitte noch einmal versuchen.'));
        }

        $request->session()->forget(self::MAILCODE);

        activity()
            ->event('passkey')
            ->performedOn($user)
            ->causedBy($user)
            ->withProperties(['objekt' => $user->name, 'passkey' => $passkey->name])
            ->log('Passkey hinzugefügt');

        if ($user->email) {
            try {
                $user->notify(new PasskeyAdded($passkey->name));
            } catch (Throwable $error) {
                // The passkey is stored - a failed info mail must not undo it.
                report($error);
            }
        }

        $request->session()->flash('success', __('Passkey hinzugefügt.'));

        return response()->json(['redirect' => route('profile.edit').'#passkeys']);
    }

    /**
     * Removing needs no password: it takes a way in away, it adds none. Only
     * the own ones - another user's id is a 404, not a hint that it exists.
     */
    public function destroy(Request $request, Passkey $passkey): RedirectResponse
    {
        $user = $request->user();

        abort_unless((int) $passkey->authenticatable_id === (int) $user->id, 404);

        $passkey->delete();

        activity()
            ->event('passkey')
            ->performedOn($user)
            ->causedBy($user)
            ->withProperties(['objekt' => $user->name, 'passkey' => $passkey->name])
            ->log('Passkey entfernt');

        return $this->back()->with('success', __('Passkey entfernt.'));
    }

    /**
     * The current password: the local one, or for a directory account the
     * one of the directory - the local password of such an account is a
     * random one nobody knows.
     */
    private function passwordMatches(User $user, string $password): bool
    {
        if ($user->auth_source === 'local') {
            return Hash::check($password, $user->password);
        }

        try {
            return app(DirectoryLogin::class)->login((string) $user->username, $password)?->is($user) ?? false;
        } catch (ValidationException) {
            // Directory unreachable or the account in no released group.
            return false;
        }
    }

    private function mailCodeError(Request $request): ?string
    {
        $expected = $request->session()->get(self::MAILCODE);
        $input = preg_replace('/\s+/', '', (string) $request->input('mail_code'));

        if (! $expected || $expected['bis'] < now()->timestamp) {
            return __('Der Code aus der Mail ist abgelaufen. Bitte einen neuen anfordern.');
        }

        if (! hash_equals($expected['hash'], $this->hash($input))) {
            return __('Der Code aus der Mail stimmt nicht.');
        }

        return null;
    }

    private function hash(string $code): string
    {
        return hash_hmac('sha256', 'passkey|'.$code, (string) config('app.key'));
    }

    private function refuse(string $field, string $message): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 422);
    }

    private function back(): RedirectResponse
    {
        return Redirect::route('profile.edit')->withFragment('passkeys');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Concerns\RedirectsAfterLogin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\LaravelPasskeys\Actions\FindPasskeyToAuthenticateAction;
use Spatie\LaravelPasskeys\Actions\GeneratePasskeyAuthenticationOptionsAction;
use Spatie\LaravelPasskeys\Support\Config;
use Throwable;

/**
 * Signing in with a passkey, see docs/adr/0016.
 *
 * Two calls from the sign-in page: options() hands out a fresh challenge,
 * store() takes the device's signature over it. The passkey stands in for
 * password and second factor - there is no one-time code afterwards.
 *
 * The brake is the origin counter of the password sign-in ('anmeldung|ip',
 * Settings > Security): there is no user name to count against, and whoever
 * tries passkeys and passwords in turn uses up the same attempts.
 */
class PasskeyLoginController extends Controller
{
    use RedirectsAfterLogin;

    /** Where the challenge waits for the answer. Taken out on use - each one counts once. */
    public const OPTIONS = 'passkey.anmeldung';

    public function options(Request $request): Response
    {
        $options = Config::getAction(
            'generate_passkey_authentication_options',
            GeneratePasskeyAuthenticationOptionsAction::class,
        )->execute();

        $request->session()->put(self::OPTIONS, $options);

        return response($options, 200, ['Content-Type' => 'application/json']);
    }

    public function store(Request $request): JsonResponse
    {
        $key = 'anmeldung|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, Setting::loginOrigin())) {
            event(new Lockout($request));

            $seconds = RateLimiter::availableIn($key);

            return $this->refuse(trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)]), 429);
        }

        $request->validate(['credential' => ['required', 'string', 'max:65535']]);

        $options = $request->session()->pull(self::OPTIONS);

        if (! is_string($options)) {
            return $this->refuse(__('Die Anmeldung mit dem Passkey ist abgelaufen. Bitte noch einmal.'), 422);
        }

        try {
            $passkey = Config::getAction('find_passkey', FindPasskeyToAuthenticateAction::class)
                ->execute((string) $request->input('credential'), $options);
        } catch (Throwable) {
            // Malformed answer: as unknown as a wrong signature.
            $passkey = null;
        }

        $user = $passkey?->authenticatable;

        if (! $user instanceof User) {
            RateLimiter::hit($key, Setting::loginLockoutSeconds());
            event(new Failed('web', null, []));

            return $this->refuse(__('Dieser Passkey ist hier nicht bekannt. Melden Sie sich mit Kennwort an und richten Sie ihn im Profil ein.'), 422);
        }

        // The signature only proves the device. Whether the account may still
        // sign in is decided here, as for the password: locked, archived
        // customer, or ended by the directory sync (hourly) - an AD account
        // closed there must not live on through a passkey.
        if ($user->isBlocked() || $user->directory_revoked_at !== null) {
            return $this->refuse(__('Dieser Zugang ist deaktiviert. Wenden Sie sich an Ihre Administration.'), 403);
        }

        RateLimiter::clear($key);

        Auth::login($user, $request->boolean('remember'));

        // As in AuthenticatedSessionController::store: a new id, and no
        // password hash from an earlier sign-in in this session.
        $request->session()->regenerate();
        $request->session()->forget(['password_hash_web', TwoFactorChallengeController::WARTET, TwoFactorChallengeController::GEMERKT]);

        return response()->json(['redirect' => $this->nachDerAnmeldung()->getTargetUrl()]);
    }

    private function refuse(string $message, int $status): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => ['passkey' => [$message]]], $status);
    }
}

<?php

namespace App\Http\Requests\Auth;

use App\Models\Setting;
use App\Models\User;
use App\Support\Directory\DirectoryLogin;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /*
    |--------------------------------------------------------------------------
    | Die Zahlen stehen unter Einstellungen > Sicherheit
    |--------------------------------------------------------------------------
    |
    | Zwei Zaehler. Der erste haengt am Nutzernamen. Wer ein einziges Kennwort
    | gegen viele Nutzernamen probiert ("Kennwort-Spraying"), loest ihn nie
    | aus, weil jeder Name seinen eigenen frischen Zaehler bekommt - deshalb
    | der zweite, der nur die Herkunft kennt.
    |
    | Dieselben Zahlen gelten in der zweiten Stufe. Sie standen dort ein
    | zweites Mal im Code, mit dem Kommentar, es seien dieselben.
    |
    */

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @return void
     *
     * @throws ValidationException
     */
    public function authenticate()
    {
        $this->ensureIsNotRateLimited();

        // Through the directory, when the name is not a local account's -
        // same counters, same lockout, same messages as locally.
        if ($this->directory()->handles((string) $this->input('username'))) {
            Auth::login($this->directoryUser(), $this->boolean('remember'));

            return;
        }

        // The lock is checked BEFORE signing in, not after.
        //
        // It used to stand behind Auth::attempt(), and that was wrong:
        // with the right password attempt() signs in and fires
        // Illuminate\Auth\Events\Login. LogLogin listens to that, sets
        // last_login_at and writes "Angemeldet" into the log. The logout()
        // afterwards takes the session back, but not the entry: every refused
        // attempt of a locked account stood in the log as a successful sign-in,
        // with a fresh date in the column "Zuletzt angemeldet". That very log
        // is the reason to lock an account instead of deleting it.
        //
        // Auth::validate() checks the same credentials, but signs nobody in
        // and fires no Login event. The second hash run only happens for
        // locked accounts - the normal case still gets by with one.
        $nutzer = User::where('username', $this->input('username'))->first();

        if ($nutzer?->isBlocked()) {
            // Erst bei stimmendem Kennwort den Grund nennen: Wer es kennt,
            // weiss ohnehin, dass es den Zugang gibt - "Zugangsdaten falsch"
            // schickte ihn nur los, ein Kennwort zu suchen, das er gar nicht
            // verloren hat. Wer es nicht kennt, erfaehrt hier nichts.
            if (Auth::validate($this->localCredentials())) {
                throw ValidationException::withMessages([
                    'username' => __('Dieser Zugang ist deaktiviert. Wenden Sie sich an Ihre Administration.'),
                ]);
            }

            // Falsches Kennwort an einem gesperrten Zugang: genau wie sonst.
            $this->failedAttempt();
        }

        // Passkey as the only second factor: the password alone is not enough.
        // Checked before signing in, for the same reason as the lock above.
        if ($nutzer?->passwordAloneRefused() && Auth::validate($this->localCredentials())) {
            $this->refusePasswordAlone();
        }

        if (! Auth::attempt($this->localCredentials(), $this->boolean('remember'))) {
            $this->failedAttempt();
        }

        // Auch den Herkunftszaehler leeren: sonst waere ein Buero, in dem sich
        // morgens 30 Leute vertippen, fuer alle gesperrt, ohne Weg zurueck
        // ausser Warten. Wer sich richtig anmeldet, hat bewiesen, dass er
        // hierher gehoert.
        RateLimiter::clear($this->throttleKey());
        RateLimiter::clear($this->herkunftKey());
    }

    protected function directory(): DirectoryLogin
    {
        return app(DirectoryLogin::class);
    }

    /**
     * Username and password for a local account only. A directory account
     * has a random password here - but should anyone ever set one (an old
     * reset link, a hand edit), it still must not let them in past the
     * directory, where they may long be locked.
     *
     * @return array<string, string>
     */
    protected function localCredentials(): array
    {
        return $this->only('username', 'password') + ['auth_source' => 'local'];
    }

    /**
     * The DokuVault account of a directory sign-in - checked like a local
     * one: wrong password counts against the limits, a locked account says
     * so only once the password was right.
     *
     * @throws ValidationException
     */
    protected function directoryUser(): User
    {
        $nutzer = $this->directory()->login((string) $this->input('username'), (string) $this->input('password'));

        if ($nutzer === null) {
            // Only the username - the log never needs the password.
            event(new Failed('web', null, ['username' => (string) $this->input('username')]));

            $this->failedAttempt();
        }

        if ($nutzer->isBlocked()) {
            throw ValidationException::withMessages([
                'username' => __('Dieser Zugang ist deaktiviert. Wenden Sie sich an Ihre Administration.'),
            ]);
        }

        if ($nutzer->passwordAloneRefused()) {
            $this->refusePasswordAlone();
        }

        RateLimiter::clear($this->throttleKey());
        RateLimiter::clear($this->herkunftKey());

        return $nutzer;
    }

    /**
     * The password was right, but the account's second factor is a passkey
     * (User::passwordAloneRefused). Only said once the password was right,
     * like the lock: whoever knows it learns nothing new.
     *
     * @throws ValidationException
     */
    protected function refusePasswordAlone(): never
    {
        throw ValidationException::withMessages([
            'username' => __('Für diesen Zugang verlangt Ihr Administrator die zweite Stufe. Melden Sie sich mit Ihrem Passkey an.'),
        ]);
    }

    /**
     * Ein gescheiterter Versuch: Zaehler hoch, immer dieselbe Meldung.
     *
     * An zwei Stellen gebraucht - beim falschen Kennwort und beim falschen
     * Kennwort an einem gesperrten Zugang. Beide muessen sich gleich
     * verhalten, sonst verraet schon die Meldung, welcher Fall vorliegt.
     *
     * @throws ValidationException
     */
    protected function failedAttempt(): void
    {
        $sperre = Setting::loginLockoutSeconds();

        RateLimiter::hit($this->throttleKey(), $sperre);
        RateLimiter::hit($this->herkunftKey(), $sperre);

        throw ValidationException::withMessages([
            'username' => trans('auth.failed'),
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @return void
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited()
    {
        $gesperrt = RateLimiter::tooManyAttempts($this->throttleKey(), Setting::loginAttempts())
            || RateLimiter::tooManyAttempts($this->herkunftKey(), Setting::loginOrigin());

        if (! $gesperrt) {
            return;
        }

        event(new Lockout($this));

        $seconds = max(
            RateLimiter::availableIn($this->throttleKey()),
            RateLimiter::availableIn($this->herkunftKey()),
        );

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * @return string
     */
    public function throttleKey()
    {
        return Str::transliterate(Str::lower($this->input('username')).'|'.$this->ip());
    }

    /**
     * Schluessel des Zaehlers, der nur die Herkunft kennt - siehe
     * VERSUCHE_JE_HERKUNFT.
     */
    public function herkunftKey(): string
    {
        return 'anmeldung|'.$this->ip();
    }
}

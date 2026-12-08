<?php

use App\Models\Passkey;
use App\Models\User;
use App\Support\Passkeys\AuthenticationOptions;
use App\Support\Passkeys\RegistrationOptions;
use Spatie\LaravelPasskeys\Actions\ConfigureCeremonyStepManagerFactoryAction;
use Spatie\LaravelPasskeys\Actions\FindPasskeyToAuthenticateAction;
use Spatie\LaravelPasskeys\Actions\StorePasskeyAction;

/*
|--------------------------------------------------------------------------
| Passkeys (spatie/laravel-passkeys), see docs/adr/0016
|--------------------------------------------------------------------------
|
| The package does the WebAuthn part: options, checking the signature,
| storing the public key. Sign-in, rate limits, logging and the pages are our
| own (PasskeyLoginController, PasskeyController) - the package's routes and
| components are not used.
|
| The two option actions are our own: a passkey replaces password and second
| factor here, so unlocking the device (fingerprint, face, PIN) is required,
| not merely preferred.
|
*/

return [
    // Not used: our controller decides where a sign-in leads (RedirectsAfterLogin).
    'redirect_to_after_login' => '/',

    'actions' => [
        'generate_passkey_register_options' => RegistrationOptions::class,
        'store_passkey' => StorePasskeyAction::class,
        'generate_passkey_authentication_options' => AuthenticationOptions::class,
        'find_passkey' => FindPasskeyToAuthenticateAction::class,
        'configure_ceremony_step_manager_factory' => ConfigureCeremonyStepManagerFactoryAction::class,
    ],

    /*
     * The relying party is this installation, identified by the host of
     * APP_URL. A passkey is bound to it: one created on the demo does not work
     * in production, and a change of domain makes the existing ones useless
     * (sign in with the password and add a new one).
     */
    'relying_party' => [
        'name' => env('APP_NAME', 'DokuVault'),
        'id' => parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST),
        'icon' => null,
    ],

    'models' => [
        'passkey' => Passkey::class,
        'authenticatable' => User::class,
    ],
];

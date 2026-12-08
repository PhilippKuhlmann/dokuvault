<?php

namespace App\Support\Passkeys;

use Spatie\LaravelPasskeys\Actions\GeneratePasskeyAuthenticationOptionsAction;
use Spatie\LaravelPasskeys\Support\Config;
use Spatie\LaravelPasskeys\Support\Serializer;
use Webauthn\PublicKeyCredentialRequestOptions;

/**
 * What the browser gets to sign in with a passkey.
 *
 * No list of allowed credentials: the browser offers the passkeys it has for
 * this installation, and nobody learns from the answer whether a user name
 * exists. Unlocking the device is required (see RegistrationOptions).
 *
 * Unlike the package, nothing is put into the session here - that is the
 * controller's job, under its own key, and it takes it out again on use.
 */
class AuthenticationOptions extends GeneratePasskeyAuthenticationOptionsAction
{
    public function execute(): string
    {
        return Serializer::make()->toJson(new PublicKeyCredentialRequestOptions(
            challenge: random_bytes(32),
            rpId: Config::getRelyingPartyId(),
            allowCredentials: [],
            userVerification: PublicKeyCredentialRequestOptions::USER_VERIFICATION_REQUIREMENT_REQUIRED,
        ));
    }
}

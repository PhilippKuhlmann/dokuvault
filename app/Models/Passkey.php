<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\LaravelPasskeys\Models\Passkey as BasePasskey;
use Spatie\LaravelPasskeys\Support\CredentialRecordConverter;
use Spatie\LaravelPasskeys\Support\Serializer;
use Webauthn\PublicKeyCredentialSource;

/**
 * A passkey of a user: the public key of a credential that lives on the
 * user's device. The private key never leaves the device; nothing stored
 * here lets anyone sign in.
 *
 * The package stores the raw credential id as text through
 * mb_convert_encoding() everywhere but on PostgreSQL. The id is random
 * bytes: invalid UTF-8 sequences become "?" and different ids can end up the
 * same. Hex keeps the id intact and, unlike base64, survives MySQL comparing
 * text case-insensitively. Both the setter and the lookup use static:: here,
 * so they agree.
 *
 * @property PublicKeyCredentialSource $data
 */
class Passkey extends BasePasskey
{
    protected $table = 'passkeys';

    public static function encodeCredentialId(string $raw): string
    {
        return bin2hex($raw);
    }

    public function data(): Attribute
    {
        $serializer = Serializer::make();

        return new Attribute(
            get: fn (string $value): PublicKeyCredentialSource => CredentialRecordConverter::toPublicKeyCredentialSource(
                $serializer->fromJson($value, PublicKeyCredentialSource::class)
            ),
            set: fn (PublicKeyCredentialSource $value) => [
                'credential_id' => static::encodeCredentialId($value->publicKeyCredentialId),
                'data' => $serializer->toJson($value),
            ],
        );
    }
}

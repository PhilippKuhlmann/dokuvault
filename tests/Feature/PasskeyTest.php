<?php

use App\Http\Controllers\Auth\PasskeyLoginController;
use App\Http\Controllers\PasskeyController;
use App\Models\Passkey;
use App\Models\User;
use App\Notifications\PasskeyAdded;
use App\Notifications\TwoFactorCode;
use App\Support\Passkeys\AuthenticationOptions;
use App\Support\Passkeys\RegistrationOptions;
use App\Support\TwoFactor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\LaravelPasskeys\Actions\FindPasskeyToAuthenticateAction;
use Spatie\LaravelPasskeys\Actions\StorePasskeyAction;
use Spatie\LaravelPasskeys\Models\Concerns\HasPasskeys;
use Spatie\LaravelPasskeys\Models\Passkey as BasePasskey;
use Spatie\LaravelPasskeys\Support\CredentialRecordConverter;
use Symfony\Component\Uid\Uuid;
use Webauthn\PublicKeyCredentialDescriptor;
use Webauthn\PublicKeyCredentialSource;
use Webauthn\TrustPath\EmptyTrustPath;

/*
 * The WebAuthn part itself - signatures, attestation - is the package's and
 * web-auth's, with their own tests. Here: what we decide around it. The two
 * actions that need a real device are replaced by fakes through the config.
 */

const PASSKEY_KENNWORT = 'Ein-Gutes-Kennwort-2026';

class FakeFindPasskey extends FindPasskeyToAuthenticateAction
{
    public static ?BasePasskey $result = null;

    public function execute(string $publicKeyCredentialJson, string $passkeyOptionsJson): ?BasePasskey
    {
        return self::$result;
    }
}

class FakeStorePasskey extends StorePasskeyAction
{
    public static bool $fail = false;

    public function execute(HasPasskeys $authenticatable, string $passkeyJson, string $passkeyOptionsJson, string $hostName, array $additionalProperties = []): BasePasskey
    {
        if (self::$fail) {
            throw new RuntimeException('invalid attestation');
        }

        return $authenticatable->passkeys()->create([...$additionalProperties, 'data' => passkeySource()]);
    }
}

function passkeySource(): PublicKeyCredentialSource
{
    return CredentialRecordConverter::toPublicKeyCredentialSource(PublicKeyCredentialSource::create(
        random_bytes(32),
        PublicKeyCredentialDescriptor::CREDENTIAL_TYPE_PUBLIC_KEY,
        [],
        'none',
        EmptyTrustPath::create(),
        Uuid::fromString('00000000-0000-0000-0000-000000000000'),
        base64_decode('pQECAyYgASFYIJV56vRrFusoDf9hm3iDmllcxxXzzKyO9WruKw4kWx7zIlgg/nq63l8IMJcIdKDJcXRh9hoz0L+nVwP1Oxil3/oNQYs=', true),
        'user',
        0,
    ));
}

function passkeyUser(array $attributes = []): User
{
    $user = userWithPermissions([]);
    $user->forceFill(['password' => Hash::make(PASSKEY_KENNWORT), ...$attributes])->save();

    return $user->fresh();
}

function passkeyFor(User $user, string $name = 'MacBook'): Passkey
{
    return $user->passkeys()->create(['name' => $name, 'data' => passkeySource()]);
}

/** Fetches a challenge (as the sign-in page does) and answers it with the fake. */
function passkeySignIn($test, ?Passkey $passkey, array $extra = [])
{
    FakeFindPasskey::$result = $passkey;
    $test->postJson(route('passkeys.login-options'))->assertOk();

    return $test->postJson(route('passkeys.login'), ['credential' => '{"id":"x"}', ...$extra]);
}

beforeEach(function () {
    config([
        'passkeys.actions.find_passkey' => FakeFindPasskey::class,
        'passkeys.actions.store_passkey' => FakeStorePasskey::class,
        'passkeys.relying_party.id' => 'localhost',
    ]);
    FakeFindPasskey::$result = null;
    FakeStorePasskey::$fail = false;
});

// --- Storage -----------------------------------------------------------------

test('the credential id is stored as hex and found again', function () {
    $passkey = passkeyFor(passkeyUser());
    $raw = $passkey->data->publicKeyCredentialId;

    expect($passkey->fresh()->credential_id)->toBe(bin2hex($raw))
        ->and(Passkey::firstWhere('credential_id', Passkey::encodeCredentialId($raw))?->is($passkey))->toBeTrue()
        ->and($passkey->fresh()->data->publicKeyCredentialId)->toBe($raw);
});

test('the options demand unlocking the device and carry a strong challenge', function () {
    $user = passkeyUser();
    passkeyFor($user);

    $register = json_decode((new RegistrationOptions)->execute($user), true);
    $login = json_decode((new AuthenticationOptions)->execute(), true);

    expect($register['authenticatorSelection']['userVerification'])->toBe('required')
        ->and($register['authenticatorSelection']['residentKey'])->toBe('required')
        ->and(collect($register['pubKeyCredParams'])->pluck('alg')->all())->toBe([-7, -257])
        // The device already registered is excluded.
        ->and($register['excludeCredentials'])->toHaveCount(1)
        ->and($register['user']['name'])->toBe($user->username)
        ->and($login['userVerification'])->toBe('required')
        ->and($login['allowCredentials'] ?? [])->toBe([])
        ->and(strlen(sodium_base642bin($login['challenge'], SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING)))->toBe(32);
});

// --- Signing in --------------------------------------------------------------

test('a known passkey signs in, without a one-time code', function () {
    $user = passkeyUser([
        'two_factor_secret' => app(TwoFactor::class)->generateSecret(),
        'two_factor_confirmed_at' => now(),
    ]);
    expect($user->hasTwoFactor())->toBeTrue();

    passkeySignIn($this, passkeyFor($user))->assertOk()->assertJsonStructure(['redirect']);

    $this->assertAuthenticatedAs($user);
    expect(session(PasskeyLoginController::OPTIONS))->toBeNull();
});

test('each challenge counts once', function () {
    $passkey = passkeyFor(passkeyUser());
    FakeFindPasskey::$result = $passkey;

    $this->postJson(route('passkeys.login-options'))->assertOk();
    $this->postJson(route('passkeys.login'), ['credential' => '{}'])->assertOk();

    auth()->logout();

    // Without fetching a new challenge: refused.
    $this->postJson(route('passkeys.login'), ['credential' => '{}'])->assertStatus(422);
    $this->assertGuest();
});

test('an unknown passkey is refused and counts against the origin', function () {
    passkeySignIn($this, null)->assertStatus(422)->assertJsonValidationErrors('passkey');

    $this->assertGuest();
    expect(RateLimiter::attempts('anmeldung|127.0.0.1'))->toBe(1);
});

test('too many attempts from one origin lock passkeys too', function () {
    $passkey = passkeyFor(passkeyUser());

    for ($i = 0; $i < 100; $i++) {
        RateLimiter::hit('anmeldung|127.0.0.1', 60);
    }

    passkeySignIn($this, $passkey)->assertStatus(429);
    $this->assertGuest();
});

test('a locked account does not get in with its passkey', function () {
    $passkey = passkeyFor(passkeyUser(['deactivated_at' => now()]));

    passkeySignIn($this, $passkey)->assertStatus(403);
    $this->assertGuest();
});

test('an account ended by the directory sync does not get in with its passkey', function () {
    $user = passkeyUser(['directory_revoked_at' => now()]);

    passkeySignIn($this, passkeyFor($user))->assertStatus(403);
    $this->assertGuest();
});

// --- Second factor required ----------------------------------------------------

test('a passkey satisfies the required second factor', function () {
    $user = passkeyUser(['two_factor_required' => true]);
    expect($user->mustEnrollTwoFactor())->toBeTrue();

    passkeyFor($user);

    expect($user->fresh()->mustEnrollTwoFactor())->toBeFalse();
    $this->actingAs($user->fresh())->get(route('customer.search'))->assertOk();
});

test('with the passkey as the only second factor the password alone is refused', function () {
    $user = passkeyUser(['two_factor_required' => true]);
    passkeyFor($user);

    $this->post('/login', ['username' => $user->username, 'password' => PASSKEY_KENNWORT])
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

test('the refusal says nothing to a wrong password', function () {
    $user = passkeyUser(['two_factor_required' => true]);
    passkeyFor($user);

    $this->post('/login', ['username' => $user->username, 'password' => 'falsch'])
        ->assertSessionHasErrors(['username' => trans('auth.failed')]);
});

test('without the requirement the password keeps working next to a passkey', function () {
    $user = passkeyUser();
    passkeyFor($user);

    $this->post('/login', ['username' => $user->username, 'password' => PASSKEY_KENNWORT]);

    $this->assertAuthenticatedAs($user);
});

test('the app is refused when the passkey is the only second factor', function () {
    $user = passkeyUser(['two_factor_required' => true]);
    passkeyFor($user);

    $this->postJson('/api/mobile/login', ['username' => $user->username, 'password' => PASSKEY_KENNWORT, 'device' => 'iPhone'])
        ->assertStatus(403);

    expect($user->tokens()->count())->toBe(0);
});

test('requiring the second factor ends app sign-ins even with a passkey', function () {
    $user = passkeyUser();
    passkeyFor($user);
    $user->createToken('App iPhone', ['mobil']);

    $user->forceFill(['two_factor_required' => true])->save();

    expect($user->tokens()->count())->toBe(0);
});

// --- Adding in the profile -------------------------------------------------------

test('adding needs the current password', function () {
    $user = passkeyUser();

    $this->actingAs($user)->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => 'falsch'])
        ->assertStatus(422)->assertJsonValidationErrors('password');

    expect(session(PasskeyController::PENDING))->toBeNull();
});

test('a passkey is added, logged and announced by mail', function () {
    Notification::fake();
    $user = passkeyUser(['email' => 'rita@example.com']);

    $this->actingAs($user)->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT])
        ->assertOk()->assertJsonStructure(['challenge', 'rp', 'user']);

    $this->postJson(route('passkeys.store'), ['credential' => '{}'])->assertOk()->assertJsonStructure(['redirect']);

    expect($user->passkeys()->pluck('name')->all())->toBe(['MacBook'])
        ->and(letzterEintrag($user, 'passkey')?->description)->toBe('Passkey hinzugefügt')
        ->and(session(PasskeyController::PENDING))->toBeNull();

    Notification::assertSentTo($user, PasskeyAdded::class);
});

test('storing without options from this session is refused', function () {
    $this->actingAs(passkeyUser())->postJson(route('passkeys.store'), ['credential' => '{}'])
        ->assertStatus(422);
});

test('a rejected attestation stores nothing', function () {
    FakeStorePasskey::$fail = true;
    $user = passkeyUser();

    $this->actingAs($user)->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT])->assertOk();
    $this->postJson(route('passkeys.store'), ['credential' => '{}'])->assertStatus(422);

    expect($user->passkeys()->count())->toBe(0);
});

test('as the required second factor, adding needs the mail code', function () {
    Notification::fake();
    $user = passkeyUser(['two_factor_required' => true, 'email' => 'rita@example.com']);

    $this->actingAs($user)->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT])
        ->assertStatus(422)->assertJsonValidationErrors('mail_code');

    $this->post(route('passkeys.code'))->assertRedirect();

    $code = null;
    Notification::assertSentTo($user, TwoFactorCode::class, function ($notification) use (&$code) {
        $code = $notification->code;

        return true;
    });

    $wrong = $code === '000000' ? '111111' : '000000';

    $this->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT, 'mail_code' => $wrong])
        ->assertStatus(422)->assertJsonValidationErrors('mail_code');

    $this->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT, 'mail_code' => $code])
        ->assertOk();
});

test('the enrollment routes stay open while the second factor is missing', function () {
    $user = passkeyUser(['two_factor_required' => true]);

    $this->actingAs($user)->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT])
        ->assertOk();
    $this->postJson(route('passkeys.store'), ['credential' => '{}'])->assertOk();

    expect($user->fresh()->mustEnrollTwoFactor())->toBeFalse();
});

test('demo accounts cannot add passkeys', function () {
    config(['app.demo' => true]);
    $user = passkeyUser();
    config(['custom.demo_protected_users' => [$user->username]]);

    $this->actingAs($user)->postJson(route('passkeys.options'), ['name' => 'MacBook', 'password' => PASSKEY_KENNWORT])
        ->assertStatus(422);
});

test('the profile lists the own passkeys', function () {
    $user = passkeyUser();
    passkeyFor($user, 'Arbeits-Laptop');

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Arbeits-Laptop')
        ->assertSee('id="passkeys"', false);
});

test('the sign-in page offers the passkey', function () {
    $this->get('/login')->assertOk()->assertSee('passkeyLogin(', false);
});

// --- Removing ------------------------------------------------------------------------

test('the own passkey can be removed, another user\'s cannot', function () {
    $user = passkeyUser();
    $own = passkeyFor($user);
    $foreign = passkeyFor(passkeyUser());

    $this->actingAs($user)->delete(route('passkeys.destroy', $foreign))->assertNotFound();
    $this->delete(route('passkeys.destroy', $own))->assertRedirect();

    expect(Passkey::whereKey($own->id)->exists())->toBeFalse()
        ->and(Passkey::whereKey($foreign->id)->exists())->toBeTrue();
});

test('an administrator removes all passkeys of a user', function () {
    $user = passkeyUser();
    passkeyFor($user, 'MacBook');
    passkeyFor($user, 'iPhone');

    $this->actingAs(adminUser());
    benutzerFormular($user)->assertSee('Alle entfernen')->call('removePasskeys')->assertHasNoErrors();

    expect($user->passkeys()->count())->toBe(0)
        ->and(letzterEintrag($user, 'passkey')?->description)->toBe('Passkeys entfernt');
});

test('the user list counts a passkey as second factor', function () {
    $user = passkeyUser();
    passkeyFor($user);

    expect(User::withCount('passkeys')->find($user->id)->hasPasskey())->toBeTrue();
});

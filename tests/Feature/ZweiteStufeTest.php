<?php

use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\TwoFactorController;
use App\Models\Customer;
use App\Models\User;
use App\Notifications\TwoFactorCode;
use App\Notifications\TwoFactorEnabled;
use App\Support\TwoFactor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Spatie\Activitylog\Models\Activity;

function stufe(): TwoFactor
{
    return app(TwoFactor::class);
}

function nutzerMitZweiterStufe(string $kennwort = 'Ein-Gutes-Kennwort-2026'): array
{
    $geheimnis = stufe()->generateSecret();
    $codes = stufe()->recoveryCodes();

    $nutzer = userWithPermissions([]);
    $nutzer->forceFill([
        'password' => Hash::make($kennwort),
        'two_factor_secret' => $geheimnis,
        'two_factor_recovery_codes' => $codes,
        'two_factor_confirmed_at' => now(),
    ])->save();

    return [$nutzer->fresh(), $geheimnis, $codes];
}

// --- Einrichtung im Profil --------------------------------------------------

test('die Einrichtung zeigt QR-Code und Geheimnis zum Abtippen', function () {
    $nutzer = userWithPermissions([]);

    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password']);

    $geheimnis = session(TwoFactorController::IN_ARBEIT);
    expect($geheimnis)->not->toBeNull();

    $antwort = $this->get(route('profile.edit'));

    $antwort->assertStatus(200)
        ->assertSee('<svg', false)          // der QR-Code
        ->assertSee($geheimnis);            // und dasselbe zum Abtippen

    // Noch ist nichts scharf: ein Geheimnis, das die App vielleicht nie
    // uebernommen hat, darf niemanden aussperren.
    expect($nutzer->fresh()->hasTwoFactor())->toBeFalse();
});

test('erst ein stimmender Code schaltet sie ein', function () {
    $nutzer = userWithPermissions([]);
    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password']);
    $geheimnis = session(TwoFactorController::IN_ARBEIT);

    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode($geheimnis)])
        ->assertRedirect();

    expect($nutzer->fresh()->hasTwoFactor())->toBeTrue()
        ->and($nutzer->fresh()->two_factor_secret)->toBe($geheimnis);
});

test('ein falscher Code schaltet nichts ein', function () {
    $nutzer = userWithPermissions([]);
    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password']);

    $this->post(route('two-factor.confirm'), ['code' => '000000'])
        ->assertSessionHasErrors('code', null, 'zweiteStufe');

    expect($nutzer->fresh()->hasTwoFactor())->toBeFalse();
});

test('beim Einschalten gibt es Wiederherstellungscodes - genau einmal', function () {
    $nutzer = userWithPermissions([]);
    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password']);

    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode(session(TwoFactorController::IN_ARBEIT))]);

    expect(session('zweite-stufe-codes'))->toHaveCount(TwoFactor::CODES);

    // Beim naechsten Aufruf der Seite stehen sie nicht mehr da.
    $this->get(route('profile.edit'))->assertDontSee(session('zweite-stufe-codes')[0] ?? 'nichts');
});

test('Abschalten verlangt das Kennwort', function () {
    [$nutzer] = nutzerMitZweiterStufe();

    $this->actingAs($nutzer);
    $this->delete(route('two-factor.destroy'), ['password' => 'falsch'])
        ->assertSessionHasErrors('password', null, 'disableTwoFactor');

    expect($nutzer->fresh()->hasTwoFactor())->toBeTrue();

    $this->delete(route('two-factor.destroy'), ['password' => 'Ein-Gutes-Kennwort-2026'])
        ->assertRedirect();

    expect($nutzer->fresh()->hasTwoFactor())->toBeFalse();
});

// --- Anmeldung --------------------------------------------------------------

test('mit zweiter Stufe reicht das Kennwort nicht', function () {
    [$nutzer] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026'])
        ->assertRedirect(route('two-factor.login'));

    // Zwischen Kennwort und Code ist niemand angemeldet.
    $this->assertGuest();
    expect(session(TwoFactorChallengeController::WARTET))->toBe($nutzer->id);
});

test('der Einmalcode schliesst die Anmeldung ab', function () {
    [$nutzer, $geheimnis] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => gueltigerCode($geheimnis)]);

    $this->assertAuthenticatedAs($nutzer);
    expect(session(TwoFactorChallengeController::WARTET))->toBeNull();
});

test('ein falscher Einmalcode meldet niemanden an', function () {
    [$nutzer] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => '123456'])->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('ein Wiederherstellungscode geht auch - aber nur einmal', function () {
    [$nutzer, , $codes] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => $codes[0]]);

    $this->assertAuthenticatedAs($nutzer);
    expect($nutzer->fresh()->two_factor_recovery_codes)->toHaveCount(TwoFactor::CODES - 1);

    // Derselbe Zettel ein zweites Mal: nein.
    $this->post('/logout');
    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => $codes[0]])->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('ohne begonnene Anmeldung führt die Codeabfrage zurück zur Anmeldung', function () {
    $this->get(route('two-factor.login'))->assertRedirect(route('login'));
    $this->post(route('two-factor.login'), ['code' => '123456'])->assertRedirect(route('login'));
});

test('der Einmalcode lässt sich nicht durchprobieren', function () {
    [$nutzer, $geheimnis] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);

    foreach (range(1, 5) as $ignoriert) {
        $this->post(route('two-factor.login'), ['code' => '000000']);
    }

    // Sechs Ziffern sind eine Million Moeglichkeiten - ohne Bremse in Ruhe
    // durchzuprobieren. Selbst der richtige Code wird jetzt abgewiesen.
    $this->post(route('two-factor.login'), ['code' => gueltigerCode($geheimnis)]);

    expect(session('errors')->first('code'))->toContain('Zu viele');
    $this->assertGuest();
});

test('ohne zweite Stufe bleibt die Anmeldung wie sie war', function () {
    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['password' => Hash::make('Ein-Gutes-Kennwort-2026')])->save();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);

    $this->assertAuthenticatedAs($nutzer);
});

// --- Aufbewahrung -----------------------------------------------------------

test('Geheimnis und Wiederherstellungscodes liegen verschlüsselt', function () {
    [$nutzer, $geheimnis, $codes] = nutzerMitZweiterStufe();

    $roh = DB::table('users')->where('id', $nutzer->id)->first();

    expect($roh->two_factor_secret)->not->toBe($geheimnis)
        ->and($roh->two_factor_recovery_codes)->not->toContain($codes[0])
        ->and($nutzer->fresh()->two_factor_secret)->toBe($geheimnis);
});

test('das Geheimnis kann nicht ins Protokoll geraten', function () {
    // Wer das Geheimnis liest, kann jeden Code erzeugen. Im Aktivitäts-
    // protokoll hätte es dieselbe Wirkung wie ein Kennwort im Klartext.
    expect(config('custom.secret_columns'))
        ->toContain('two_factor_secret')
        ->toContain('two_factor_recovery_codes');

    // Aber es ist kein Kennwort - im Kennwortverlauf hätte es nichts zu suchen.
    expect(config('custom.non_password_secrets'))
        ->toContain('two_factor_secret')
        ->toContain('two_factor_recovery_codes');
});

// --- Verlorenes Telefon -----------------------------------------------------

test('ein Administrator kann die zweite Stufe zurücksetzen', function () {
    [$nutzer] = nutzerMitZweiterStufe();
    $admin = userWithPermissions(['admin_user']);

    $this->actingAs($admin);
    benutzerFormular($nutzer)->call('resetTwoFactor')->assertHasNoErrors();

    expect($nutzer->fresh()->hasTwoFactor())->toBeFalse();

    // Und es steht im Protokoll, wer es war.
    // Mit Ereignisnamen: Ohne einen steht in der Protokollspalte nur "—", und
    // filtern liesse sich der Eintrag auch nicht.
    expect(Activity::latest('id')->first())
        ->description->toBe('Zweite Stufe zurückgesetzt')
        ->event->toBe('zweite_stufe');
});

test('ohne das Recht admin_user geht das nicht', function () {
    [$nutzer] = nutzerMitZweiterStufe();

    $this->actingAs(userWithPermissions([]));
    benutzerFormular($nutzer)->assertForbidden();

    expect($nutzer->fresh()->hasTwoFactor())->toBeTrue();
});

test('ein fremder Nutzer kann die zweite Stufe eines anderen nicht abschalten', function () {
    // Die Profilroute kennt nur den eigenen Zugang - es gibt gar keinen
    // Parameter, über den ein fremder hineinkäme.
    [$opfer] = nutzerMitZweiterStufe();
    [$angreifer] = nutzerMitZweiterStufe();

    $this->actingAs($angreifer);
    $this->delete(route('two-factor.destroy'), ['password' => 'Ein-Gutes-Kennwort-2026']);

    expect($opfer->fresh()->hasTwoFactor())->toBeTrue()
        ->and($angreifer->fresh()->hasTwoFactor())->toBeFalse();
});

// --- Der Administrator verlangt sie ----------------------------------------

test('wer sie einrichten muss, kommt nur bis zum eigenen Profil', function () {
    $nutzer = userWithPermissions(['server_viewAny']);
    $nutzer->forceFill(['two_factor_required' => true])->save();

    $this->actingAs($nutzer);

    // Mit Sprungmarke auf den Abschnitt, um den es geht.
    $ziel = route('profile.edit').'#two-factor';

    $this->get(route('customer.search'))->assertRedirect($ziel);
    $this->get(route('admin.dashboard'))->assertRedirect($ziel);

    // Das Profil selbst muss offen bleiben - dort steht der Weg hinaus.
    $this->get(route('profile.edit'))->assertStatus(200);
});

test('nach der Einrichtung ist der Weg wieder frei', function () {
    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['two_factor_required' => true])->save();

    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password']);
    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode(session(TwoFactorController::IN_ARBEIT))]);

    expect($nutzer->fresh()->mustEnrollTwoFactor())->toBeFalse();

    $this->get(route('customer.search'))->assertStatus(200);
});

test('verlangt heisst: der Benutzer kann sie nicht abschalten', function () {
    [$nutzer] = nutzerMitZweiterStufe();
    $nutzer->forceFill(['two_factor_required' => true])->save();

    $this->actingAs($nutzer->fresh())
        ->delete(route('two-factor.destroy'), ['password' => 'Ein-Gutes-Kennwort-2026'])
        ->assertSessionHasErrors('password', null, 'disableTwoFactor');

    expect($nutzer->fresh()->hasTwoFactor())->toBeTrue();
});

test('Livewire bleibt offen, damit das Profil bedienbar ist', function () {
    // Die Seiten dahinter sind ohnehin gesperrt - man kommt nicht hin. Aber
    // Sprachumschaltung und Formulare auf dem Profil laufen darueber.
    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['two_factor_required' => true])->save();

    $this->actingAs($nutzer);
    $this->post('/locale/en')->assertRedirect();
});

test('ein Administrator setzt und löst die Pflicht über das Formular', function () {
    $admin = userWithPermissions(['admin_user']);
    $kunde = userWithPermissions([]);

    $daten = [
        'name' => $kunde->name,
        'username' => $kunde->username,
        'email' => null,
        'role_id' => $kunde->role_id,
        'customer_id' => null,
        'two_factor_required' => '1',
    ];

    $this->actingAs($admin);
    benutzerSpeichern($kunde, $daten);
    expect($kunde->fresh()->two_factor_required)->toBeTrue();

    // Der Haken fehlt, wenn er nicht gesetzt ist - der Browser schickt ihn gar
    // nicht mit. Ohne prepareForValidation liesse sich die Pflicht nie wieder
    // loeschen.
    unset($daten['two_factor_required']);

    benutzerSpeichern($kunde, $daten);
    expect($kunde->fresh()->two_factor_required)->toBeFalse();
});

test('auf der Demo wird niemand gezwungen', function () {
    // Dort teilen sich alle Besucher einen Zugang: Der erste, der eine App
    // verbindet, sperrt alle uebrigen aus.
    config(['app.demo' => true]);

    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['two_factor_required' => true])->save();

    config(['custom.demo_protected_users' => [$nutzer->username]]);

    expect($nutzer->fresh()->mustEnrollTwoFactor())->toBeFalse();

    $this->actingAs($nutzer->fresh())->get(route('customer.search'))->assertStatus(200);
});

// --- Wiederherstellungscodes gehen zur Neige --------------------------------

test('ein verbrauchter Wiederherstellungscode sagt, wie viele noch da sind', function () {
    [$nutzer, , $codes] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => $codes[0]]);

    expect(session('warnung'))->toContain((string) (TwoFactor::CODES - 1));
});

test('beim letzten Code steht da, was zu tun ist', function () {
    // Wer nicht mitzaehlt, merkt beim naechsten verlorenen Telefon, dass
    // keiner mehr uebrig war - und kommt dann gar nicht mehr herein.
    [$nutzer, , $codes] = nutzerMitZweiterStufe();
    $nutzer->forceFill(['two_factor_recovery_codes' => [$codes[0]]])->save();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => $codes[0]]);

    expect(session('warnung'))->toContain('letzter Wiederherstellungscode');
});

test('der gewöhnliche Einmalcode löst keine Warnung aus', function () {
    [$nutzer, $geheimnis] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => gueltigerCode($geheimnis)]);

    expect(session('warnung'))->toBeNull();
});

test('die Warnung überlebt eine Weiterleitung und wird genau einmal gezeigt', function () {
    // Ein Flash gilt einen Aufruf. Nach der Anmeldung liegt aber oft noch eine
    // Weiterleitung dazwischen - ein Administrator wird von der Kundensuche in
    // den Adminbereich geschickt -, und der Hinweis waere dort schon
    // verbraucht, ohne je gezeigt worden zu sein.
    [$nutzer, , $codes] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);

    // followingRedirects: genau der Weg, den der Browser geht - samt der
    // Weiterleitungen dazwischen.
    // Mit Sprache: Ohne Angabe entscheidet die Browsersprache, und der Text
    // waere englisch - siehe SetLocale.
    $this->withHeaders(['Accept-Language' => 'de'])
        ->followingRedirects()
        ->post(route('two-factor.login'), ['code' => $codes[0]])
        ->assertSee('Wiederherstellungscode verbraucht');

    // Und danach ist sie weg.
    $this->get(route('profile.edit'))->assertDontSee('Wiederherstellungscode verbraucht');
});

/*
 * Die Spalte zeigt Zeichen statt Woerter. Der Fall, der dabei still kaputtgehen
 * kann: "verlangt, offen" faellt mit "nicht eingerichtet" zusammen, weil beides
 * "nicht an" ist - und dann sieht ein Administrator nicht mehr, bei wem er
 * etwas angeordnet hat, das noch aussteht. Ein Zeichen kann das nicht selbst
 * erzaehlen, deshalb wird hier geprueft, dass es drei verschiedene bleiben.
 */
test('die Benutzerliste zeigt die zweite Stufe als drei unterscheidbare Zeichen', function () {
    [$eingerichtet] = nutzerMitZweiterStufe();

    $offen = userWithPermissions([]);
    $offen->forceFill(['two_factor_required' => true])->save();

    userWithPermissions([]); // weder eingerichtet noch verlangt

    $antwort = $this->actingAs(userWithPermissions(['admin_user']))
        ->get(route('admin.user.index'));

    $antwort->assertOk()
        // Am Attribut und nicht am blossen Wort: "eingerichtet" steht auch
        // anderswo auf der Seite, und ein Test, der davon gruen wird, prueft
        // nichts. Die Bedeutung haengt damit zugleich nicht an Form und Farbe
        // allein - Vorlesewerkzeuge lesen genau dieses Attribut.
        ->assertSee('aria-label="'.__('eingerichtet').'"', false)
        ->assertSee('aria-label="'.__('verlangt, offen').'"', false)
        ->assertSee('title="'.__('nicht eingerichtet').'"', false)
        // ... und die drei Zeichen sind wirklich verschieden gefaerbt.
        ->assertSee('text-green-600', false)
        ->assertSee('text-amber-600', false);

    expect($eingerichtet->hasTwoFactor())->toBeTrue();
    expect($offen->fresh()->hasTwoFactor())->toBeFalse();
});

test('ein angenommener Einmalcode gilt nicht ein zweites Mal', function () {
    [$nutzer, $geheimnis] = nutzerMitZweiterStufe();
    $code = gueltigerCode($geheimnis);

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => $code]);
    $this->assertAuthenticatedAs($nutzer);

    // Someone who watched the code being typed tries it inside its window.
    $this->post('/logout');
    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);
    $this->post(route('two-factor.login'), ['code' => $code])->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('die Bremse zählt über alle Adressen eines Nutzers', function () {
    [$nutzer, $geheimnis] = nutzerMitZweiterStufe();

    $this->post('/login', ['username' => $nutzer->username, 'password' => 'Ein-Gutes-Kennwort-2026']);

    // 20 wrong guesses, each from another address (5 per address would pass
    // the per-address limit).
    foreach (range(1, 20) as $i) {
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.'.$i])
            ->post(route('two-factor.login'), ['code' => '000000']);
    }

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.1.1'])
        ->post(route('two-factor.login'), ['code' => gueltigerCode($geheimnis)]);

    expect(session('errors')->first('code'))->toContain('Zu viele');
    $this->assertGuest();
});

test('ein Kundennutzer bekommt auch mit angehaktem admin-Recht keinen Admin-Zugriff', function () {
    $nutzer = userWithPermissions(['admin_customer', 'admin_user']);
    expect(Gate::forUser($nutzer)->allows('admin_customer'))->toBeTrue();

    $nutzer->forceFill(['customer_id' => Customer::factory()->create()->id])->save();

    expect(Gate::forUser($nutzer->fresh())->allows('admin_customer'))->toBeFalse()
        ->and(Gate::forUser($nutzer->fresh())->allows('admin_bereich'))->toBeFalse();
});

/** A Livewire update request as the browser sends it, for one component. */
function livewireUpdate(string $komponente): array
{
    return ['components' => [[
        'snapshot' => json_encode(['data' => [], 'memo' => ['id' => 'x', 'name' => $komponente], 'checksum' => 'x']),
        'updates' => [],
        'calls' => [],
    ]]];
}

test('wer die zweite Stufe einrichten muss, erreicht über Livewire nur die Profil-Komponenten', function () {
    $nutzer = userWithPermissions(['logingeneral_viewAny']);
    $nutzer->forceFill(['two_factor_required' => true])->save();
    $this->actingAs($nutzer);

    $update = route('default-livewire.update');

    // A password field from a page loaded before the requirement was set.
    $this->postJson($update, livewireUpdate('password-field'))->assertForbidden();
    $this->postJson($update, livewireUpdate('secret-field'))->assertForbidden();

    // The profile component passes the middleware (Livewire itself then
    // rejects the made-up checksum - anything but our 403).
    expect($this->postJson($update, livewireUpdate('notification-profile'))->status())->not->toBe(403);
});

test('ohne Pflicht bleibt Livewire unberührt', function () {
    $this->actingAs(userWithPermissions(['logingeneral_viewAny']));

    expect($this->postJson(route('default-livewire.update'), livewireUpdate('password-field'))->status())->not->toBe(403);
});

// --- Mail code when setting up --------------------------------------------------

/** Begins the setup for a user with an address and returns the mailed code. */
function einrichtungMitMail(User $nutzer): string
{
    Notification::fake();

    test()->actingAs($nutzer)->post(route('two-factor.begin'), ['password' => 'password']);

    $code = null;
    Notification::assertSentTo($nutzer, TwoFactorCode::class, function ($mail) use (&$code) {
        $code = $mail->code;

        return true;
    });

    return $code;
}

test('mit E-Mail-Adresse braucht die Einrichtung den Code aus der Mail', function () {
    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['email' => 'nutzer@example.test'])->save();
    $code = einrichtungMitMail($nutzer);
    $geheimnis = session(TwoFactorController::IN_ARBEIT);

    // Whoever only knows the password has no mail code.
    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode($geheimnis)])
        ->assertSessionHasErrors('mail_code', null, 'zweiteStufe');
    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode($geheimnis), 'mail_code' => $code === '000000' ? '111111' : '000000'])
        ->assertSessionHasErrors('mail_code', null, 'zweiteStufe');
    expect($nutzer->fresh()->hasTwoFactor())->toBeFalse();

    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode($geheimnis), 'mail_code' => $code]);

    expect($nutzer->fresh()->hasTwoFactor())->toBeTrue();
    Notification::assertSentTo($nutzer, TwoFactorEnabled::class);
});

test('der Code aus der Mail läuft ab', function () {
    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['email' => 'nutzer@example.test'])->save();
    $code = einrichtungMitMail($nutzer);
    $geheimnis = session(TwoFactorController::IN_ARBEIT);

    $this->travel(TwoFactorController::MAILCODE_MINUTEN + 1)->minutes();

    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode($geheimnis), 'mail_code' => $code])
        ->assertSessionHasErrors('mail_code', null, 'zweiteStufe');
    expect($nutzer->fresh()->hasTwoFactor())->toBeFalse();
});

test('ohne E-Mail-Adresse geht die Einrichtung ohne Mail', function () {
    Notification::fake();
    $nutzer = userWithPermissions([]);

    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password']);
    $this->post(route('two-factor.confirm'), ['code' => gueltigerCode(session(TwoFactorController::IN_ARBEIT))]);

    expect($nutzer->fresh()->hasTwoFactor())->toBeTrue();
    Notification::assertNothingSent();
});

test('lässt sich die Mail nicht senden, beginnt die Einrichtung nicht', function () {
    $nutzer = userWithPermissions([]);
    $nutzer->forceFill(['email' => 'nutzer@example.test'])->save();
    Notification::shouldReceive('send')->andThrow(new RuntimeException('SMTP weg'));

    $this->actingAs($nutzer);
    $this->post(route('two-factor.begin'), ['password' => 'password'])
        ->assertSessionHasErrors('einrichtung', null, 'zweiteStufe');

    expect(session(TwoFactorController::IN_ARBEIT))->toBeNull();
});

// Without an address there is no code by mail: an open session alone could
// set up a foreign app and lock the owner out.
test('without an email address the setup asks for the password', function () {
    $user = userWithPermissions([]);
    $this->actingAs($user);

    $this->get(route('profile.edit'))->assertSee('id="begin_password"', false);
    $this->post(route('two-factor.begin'))->assertSessionHasErrors('password', null, 'zweiteStufe');
    $this->post(route('two-factor.begin'), ['password' => 'falsch'])->assertSessionHasErrors('password', null, 'zweiteStufe');
    expect(session(TwoFactorController::IN_ARBEIT))->toBeNull();

    $user->forceFill(['email' => 'nutzer@example.test'])->save();
    $this->get(route('profile.edit'))->assertDontSee('id="begin_password"', false);
});

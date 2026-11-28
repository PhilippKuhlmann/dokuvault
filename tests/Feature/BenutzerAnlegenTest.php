<?php

use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use App\Support\Admin\UserAdministration;

/**
 * Das Formular des Adminbereichs, ueber das Benutzer entstehen. Wer hier eine
 * Kundennummer setzt, entscheidet damit, ob jemand nur einen Kunden sieht oder
 * alle - es gibt keine zweite Stelle, an der das haengt.
 */
function alsBenutzerverwalter(): User
{
    $nutzer = userWithPermissions(['admin_user']);
    test()->actingAs($nutzer);

    return $nutzer;
}

function benutzerdaten(array $abweichend = []): array
{
    return array_merge([
        'name' => 'Neue Kollegin',
        'username' => 'neue.kollegin',
        'password' => 'Ein-Gutes-Kennwort-2026',
        'email' => null,
        'role_id' => Role::first()->id,
        'customer_id' => null,
    ], $abweichend);
}

test('ein Benutzer ohne Kunde lässt sich anlegen - das ist der Techniker', function () {
    alsBenutzerverwalter();

    benutzerAnlegen(benutzerdaten())
        ->assertRedirect(route('admin.user.index'));

    expect(User::where('username', 'neue.kollegin')->first()->customer_id)->toBeNull();
});

test('ein Benutzer mit Kunde lässt sich anlegen', function () {
    alsBenutzerverwalter();
    $kunde = Customer::factory()->create();

    benutzerAnlegen(benutzerdaten(['customer_id' => $kunde->id]))
        ->assertRedirect(route('admin.user.index'));

    expect(User::where('username', 'neue.kollegin')->first()->customer_id)->toBe($kunde->id);
});

test('eine Kundennummer, die es nicht gibt, wird abgewiesen', function () {
    alsBenutzerverwalter();

    benutzerAnlegen(benutzerdaten(['customer_id' => 999999]))
        ->assertHasErrors('customer_id');

    expect(User::where('username', 'neue.kollegin')->exists())->toBeFalse();
});

test('ein Kunde im Papierkorb zählt nicht', function () {
    alsBenutzerverwalter();
    $kunde = Customer::factory()->create();
    $kunde->delete();

    benutzerAnlegen(benutzerdaten(['customer_id' => $kunde->id]))
        ->assertHasErrors('customer_id');
});

test('eine Rolle, die es nicht gibt, wird abgewiesen', function () {
    alsBenutzerverwalter();

    benutzerAnlegen(benutzerdaten(['role_id' => 999999]))
        ->assertHasErrors('role_id');
});

test('kurze Kennwörter werden abgewiesen', function () {
    alsBenutzerverwalter();

    benutzerAnlegen(benutzerdaten(['password' => 'kurz12']))
        ->assertHasErrors('password');
});

test('keine Regel haengt mehr an festen Rollennummern', function () {
    // required_if:role_id,98,99 stammte aus einer Zeit vor dem Rollen-
    // Adminbereich. Rollen bekommen dort fortlaufende Nummern; 98 und 99 gibt
    // es in keiner Installation, die Regel war nie wahr. Ob jemand Kundennutzer
    // ist, haengt an der customer_id, nicht an seiner Rolle.
    $regeln = json_encode(UserAdministration::rules(creating: true, invite: false));

    expect($regeln)->not->toContain('98')
        ->and($regeln)->not->toContain('required_if');
});

test('die Auswahl sagt, was "kein Kunde" bedeutet', function () {
    // "Kein Kunde" liest sich harmlos. Wer es aus Versehen stehen laesst, legt
    // einen Benutzer an, der die Daten aller Kunden sieht.
    alsBenutzerverwalter();

    $this->get(route('admin.user.create'))
        ->assertSee('Kein Kunde – sieht alle Kunden');
});

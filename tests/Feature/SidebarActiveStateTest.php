<?php

use App\Models\Customer;
use App\Support\NavigationState;

/*
 * Die Seitenleiste listet nur die Uebersichtsseiten. Auf einer Seite darunter -
 * etwa /kunde/checklists/settings - klappte die Gruppe deshalb zu und kein
 * Eintrag war markiert: man sah nicht mehr, wo man ist.
 */

/** Steht der Knopf der Gruppe offen? */
function gruppeOffen(string $html, string $label): bool
{
    return (bool) preg_match(
        '/aria-expanded="true"[^>]*aria-controls="dropdown-'.preg_quote($label, '/').'"/',
        $html
    );
}

/** Ist der Link auf diese Adresse als aktiv markiert? */
function linkAktiv(string $html, string $href): bool
{
    preg_match('/<a href="'.preg_quote(e($href), '/').'"(.*?)>/s', $html, $treffer);

    return isset($treffer[1]) && str_contains($treffer[1], 'border-cerulean-600');
}

it('markiert die Uebersicht und laesst die Gruppe offen, auch auf einer Unterseite', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['checklist_manage']));

    $html = $this->get(route('checklist.settings', $customer))->assertOk()->getContent();

    expect(gruppeOffen($html, 'Kunde'))->toBeTrue()
        ->and(linkAktiv($html, route('checklist.index', $customer)))->toBeTrue();
});

it('markiert die Uebersicht weiter auf der Uebersichtsseite selbst', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['checklist_manage']));

    $html = $this->get(route('checklist.index', $customer))->assertOk()->getContent();

    expect(gruppeOffen($html, 'Kunde'))->toBeTrue()
        ->and(linkAktiv($html, route('checklist.index', $customer)))->toBeTrue();
});

it('oeffnet nur die Gruppe, zu der die Seite gehoert', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['checklist_manage', 'server_viewAny']));

    $html = $this->get(route('checklist.settings', $customer))->assertOk()->getContent();

    expect(gruppeOffen($html, 'Server'))->toBeFalse();
});

/*
 * Der Praefix endet an einer ganzen Pfadstufe. Ohne diese Grenze wuerde
 * /kunde/network auch /kunde/network-map, /kunde/networkshare und
 * /kunde/networkswitch markieren.
 */
it('markiert nur bis zur naechsten Pfadstufe', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['network_viewAny']));

    $this->get(route('networkmap.index', $customer))->assertOk();

    expect(NavigationState::isActive(route('network.index', $customer)))->toBeFalse()
        ->and(NavigationState::isActive(route('networkmap.index', $customer)))->toBeTrue();
});

/*
 * Admin › Dashboard groups the overview at /admin with EOL and the backups of
 * all customers. /admin is the parent of every admin page, so the overview
 * link compares exactly - otherwise it would light up and hold the group open
 * everywhere in the admin area.
 */
it('opens the admin dashboard group on its own pages only', function () {
    $this->actingAs(adminUser());

    $eol = $this->get(route('admin.eol.index'))->assertOk()->getContent();
    $overview = $this->get(route('admin.dashboard'))->assertOk()->getContent();
    $users = $this->get(route('admin.user.index'))->assertOk()->getContent();

    expect(gruppeOffen($eol, 'Dashboard'))->toBeTrue()
        ->and(linkAktiv($eol, route('admin.eol.index')))->toBeTrue()
        ->and(linkAktiv($eol, route('admin.dashboard')))->toBeFalse()
        ->and(gruppeOffen($overview, 'Dashboard'))->toBeTrue()
        ->and(linkAktiv($overview, route('admin.dashboard')))->toBeTrue()
        ->and(gruppeOffen($users, 'Dashboard'))->toBeFalse()
        ->and(linkAktiv($users, route('admin.dashboard')))->toBeFalse();
});

it('lists EOL and the backups of all customers under the admin dashboard', function () {
    $html = $this->actingAs(adminUser())->get(route('admin.dashboard'))->assertOk()->getContent();

    expect($html)->toContain('Backups aller Kunden')
        ->not->toContain('aria-controls="dropdown-Betriebssysteme"')
        ->not->toContain('aria-controls="dropdown-Backups"');
});

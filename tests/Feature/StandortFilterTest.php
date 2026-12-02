<?php

use App\Models\ADUser;
use App\Models\Customer;
use App\Models\OperatingSystem;
use App\Models\Server;
use App\Models\Site;
use App\Models\VM;
use App\Support\SiteFilter;

/*
 * Der in der Seitenleiste gewählte Standort (session('site')) muss die
 * Gerätelisten filtern. Seit die Listen über App\Livewire\ObjektListe laufen,
 * wurde er dort nicht mehr angewandt - die Liste zeigte alle Geräte des Kunden,
 * egal welcher Standort gewählt war.
 */
test('die Geräteliste zeigt nur Geräte des gewählten Standorts', function () {
    $customer = Customer::factory()->create();
    $hamburg = Site::factory()->create(['customer_id' => $customer->id]);
    $muenchen = Site::factory()->create(['customer_id' => $customer->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Debian 13']);

    Server::create([
        'customer_id' => $customer->id, 'site_id' => $hamburg->id,
        'name' => 'SRV-HAMBURG', 'operating_system_id' => $os->id,
    ]);
    Server::create([
        'customer_id' => $customer->id, 'site_id' => $muenchen->id,
        'name' => 'SRV-MUENCHEN', 'operating_system_id' => $os->id,
    ]);

    $this->actingAs(userWithPermissions(['server_viewAny']));

    // Ohne Standort ("all"): beide.
    $this->withSession(['site' => 'all'])->get("/{$customer->slug}/server")
        ->assertSee('SRV-HAMBURG')
        ->assertSee('SRV-MUENCHEN');

    // Hamburg gewählt: nur Hamburg.
    $this->withSession(['site' => $hamburg->id])->get("/{$customer->slug}/server")
        ->assertSee('SRV-HAMBURG')
        ->assertDontSee('SRV-MUENCHEN');
});

test('ein fremder Standort filtert nicht (fällt auf alle zurück)', function () {
    $customer = Customer::factory()->create();
    $fremderKunde = Customer::factory()->create();
    $fremderStandort = Site::factory()->create(['customer_id' => $fremderKunde->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Debian 13']);

    Server::create([
        'customer_id' => $customer->id, 'site_id' => Site::factory()->create(['customer_id' => $customer->id])->id,
        'name' => 'SRV-EIGEN', 'operating_system_id' => $os->id,
    ]);

    $this->actingAs(userWithPermissions(['server_viewAny']));

    // Ein Standort aus einem anderen Kunden darf die Liste nicht leerfiltern.
    $this->withSession(['site' => $fremderStandort->id])->get("/{$customer->slug}/server")
        ->assertSee('SRV-EIGEN');
});

test('ein aus der globalen Suche markierter Eintrag erscheint trotz anderem Standortfilter', function () {
    // Der Treffer der globalen Suche soll unabhängig vom in der Seitenleiste
    // gewählten Standort angesprungen werden - sonst versteckt der Filter genau
    // das Gerät, zu dem man springen wollte.
    $customer = Customer::factory()->create();
    $hamburg = Site::factory()->create(['customer_id' => $customer->id]);
    $muenchen = Site::factory()->create(['customer_id' => $customer->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Debian 13']);

    $srvHamburg = Server::create([
        'customer_id' => $customer->id, 'site_id' => $hamburg->id,
        'name' => 'SRV-HAMBURG', 'operating_system_id' => $os->id,
    ]);

    $this->actingAs(userWithPermissions(['server_viewAny']));

    // München gewählt, aber der Hamburger Server ist der Treffer.
    $this->withSession(['site' => $muenchen->id])
        ->get("/{$customer->slug}/server?highlight={$srvHamburg->id}")
        ->assertSee('SRV-HAMBURG')
        ->assertSee('data-highlight', false);

    // Without highlight the site filter applies as before: Munich hides Hamburg.
    $this->withSession(['site' => $muenchen->id])
        ->get("/{$customer->slug}/server")
        ->assertDontSee('SRV-HAMBURG');
});

test('the global search finds a VM on page two even when all VMs were created in the same second', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $this->actingAs(userWithPermissions(['vm_viewAny']));

    // As an agent creates them: one run, one timestamp for all.
    $jetzt = now()->startOfSecond();
    $vms = collect(range(1, 60))->map(fn ($i) => VM::forceCreate([
        'customer_id' => $customer->id, 'site_id' => $site->id, 'name' => sprintf('VM-%03d', $i),
        'created_at' => $jetzt, 'updated_at' => $jetzt,
    ]));

    // Ties broken by id (newest first) - the same order for the page jump
    // and for the page shown.
    $ziel = $vms[19];
    $this->get("/{$customer->slug}/vm?highlight={$ziel->id}")
        ->assertSee('VM-020')
        ->assertSee('data-highlight', false);
});

// Tabellenlisten (AD-Benutzer, Logins ...): Die Markierung stand auf einem div
// zwischen tbody und tr. Der Browser schob das div leer vor die Tabelle, der
// Treffer leuchtete nicht auf. Jetzt traegt die Tabelle die Zeilennummer.
test('the global search highlights the matching row in a table list', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['aduser_viewAny']));

    $benutzer = collect(['anna.alt', 'bernd.berg', 'clara.cort'])->map(fn ($name) => ADUser::create([
        'customer_id' => $customer->id, 'username' => $name, 'enabled' => true,
    ]));

    $html = $this->get("/{$customer->slug}/aduser?highlight={$benutzer[1]->id}")->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);

    $marker = $xpath->query('//*[@data-highlight-row]');
    expect($marker)->toHaveCount(1);

    $zeilen = $xpath->query('.//tbody//tr', $marker->item(0));
    $zeile = $zeilen->item((int) $marker->item(0)->getAttribute('data-highlight-row'));
    expect($zeile->textContent)->toContain('bernd.berg');

    // Kein Marker mehr innerhalb der Tabelle.
    expect($xpath->query('//tbody//*[@data-highlight]'))->toHaveCount(0);
});

test('SiteFilter only counts a site of the customer looked at', function () {
    $customer = Customer::factory()->create();
    $other = Customer::factory()->create();
    $own = Site::factory()->create(['customer_id' => $customer->id]);
    $foreign = Site::factory()->create(['customer_id' => $other->id]);

    $siteFor = function ($value) use ($customer) {
        session(['site' => $value]);

        return SiteFilter::siteId($customer);
    };

    expect($siteFor(null))->toBeNull()
        ->and($siteFor('all'))->toBeNull()
        ->and($siteFor($foreign->id))->toBeNull()
        ->and($siteFor((string) $own->id))->toBe($own->id)
        ->and(SiteFilter::siteId($customer->id))->toBe($own->id);
});

test('SiteFilter leaves kinds without a site alone', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    session(['site' => $site->id]);

    // AD users belong to the customer, not to a place.
    $sql = SiteFilter::apply(ADUser::forCustomer($customer), $customer)->toSql();
    expect($sql)->not->toContain('site_id');

    $sql = SiteFilter::apply(Server::forCustomer($customer), $customer)->toSql();
    expect($sql)->toContain('"servers"."site_id"');
});

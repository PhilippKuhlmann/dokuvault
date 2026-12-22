<?php

use App\Models\Customer;
use App\Models\Domain;
use App\Models\Firewall;
use App\Models\NetworkSwitch;
use App\Models\OperatingSystem;
use App\Models\Server;
use App\Models\SipAccount;
use App\Models\Site;

function dashboardKunde(): array
{
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);

    return [$customer, $site];
}

test('support end lists devices and operating systems, but not distant ones', function () {
    [$customer, $site] = dashboardKunde();
    $this->actingAs(userWithPermissions(['server_viewAny', 'networkswitch_viewAny']));

    $alt = OperatingSystem::factory()->create(['name' => 'Windows Server 2012 R2', 'eol_date' => now()->subYear()]);
    $neu = OperatingSystem::factory()->create(['name' => 'Windows Server 2025', 'eol_date' => now()->addYears(8)]);

    Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => $alt->id, 'name' => 'SRV-ALT']);
    Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => $neu->id, 'name' => 'SRV-NEU']);
    NetworkSwitch::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'name' => 'SW-EOL', 'eol_date' => now()->addDays(30)->format('Y-m-d')]);

    $this->get(route('customer.dashboard', $customer))
        ->assertSee('Support-Ende')
        ->assertSee('SRV-ALT')
        ->assertSee('Windows Server 2012 R2')
        ->assertSee('SW-EOL')
        // Not via assertDontSee: SRV-NEU is in "Zuletzt geändert", it was just created.
        ->assertViewHas('endOfSupport', fn ($liste) => $liste->pluck('name')->sort()->values()->all() === ['SRV-ALT', 'SW-EOL']);
});

test('support end hides types the user may not list', function () {
    [$customer, $site] = dashboardKunde();
    $this->actingAs(userWithPermissions(['networkswitch_viewAny']));

    Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Windows 2008', 'eol_date' => now()->subYears(5)])->id,
        'name' => 'SRV-VERBORGEN']);

    $this->get(route('customer.dashboard', $customer))->assertDontSee('SRV-VERBORGEN');
});

test('recent changes show this customer only and only visible types', function () {
    [$customer, $site] = dashboardKunde();
    [$fremd] = dashboardKunde();
    $this->actingAs(userWithPermissions(['sipaccount_viewAny']));

    SipAccount::factory()->create(['customer_id' => $customer->id, 'provider' => 'Eigener-Anbieter']);
    SipAccount::factory()->create(['customer_id' => $fremd->id, 'provider' => 'Fremder-Anbieter']);
    NetworkSwitch::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'SW-OHNE-RECHT']);

    $this->get(route('customer.dashboard', $customer))
        ->assertSee('Zuletzt geändert')
        ->assertSee('Eigener-Anbieter')
        ->assertDontSee('Fremder-Anbieter')
        ->assertDontSee('SW-OHNE-RECHT');
});

test('the counter row stays at twelve tiles at most', function () {
    [$customer] = dashboardKunde();
    $this->actingAs(adminUser());

    $this->get(route('customer.dashboard', $customer))
        ->assertViewHas('tiles', fn ($tiles) => count($tiles) <= 12);
});

test('dashboard links highlight the entry like the global search', function () {
    [$customer, $site] = dashboardKunde();
    $this->actingAs(userWithPermissions(['server_viewAny']));

    $server = Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Windows 2008', 'eol_date' => now()->subYear()])->id,
        'name' => 'SRV-MARKIERT', 'warranty_until' => now()->addDays(5)->format('Y-m-d')]);

    $ziel = route('server.index', [$customer, 'highlight' => $server->id]);

    $this->get(route('customer.dashboard', $customer))
        ->assertViewHas('endOfSupport', fn ($l) => $l->first()['url'] === $ziel)
        ->assertViewHas('expiringWarranties', fn ($l) => $l->first()['url'] === $ziel)
        ->assertViewHas('recentChanges', fn ($l) => $l->first()['url'] === $ziel);
});

test('expiry tiles only appear when something is due', function () {
    [$customer, $site] = dashboardKunde();
    $this->actingAs(userWithPermissions(['server_viewAny', 'licensesoftware_viewAny', 'certificate_viewAny']));

    Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Debian 13', 'eol_date' => null])->id,
        'name' => 'SRV-GARANTIE', 'warranty_until' => now()->addDays(10)->format('Y-m-d')]);

    $this->get(route('customer.dashboard', $customer))
        ->assertSee('Ablaufende Garantien')
        ->assertDontSee('Ablaufende Lizenzen')
        ->assertDontSee('Ablaufende Zertifikate')
        ->assertDontSee('Support-Ende');
});

/**
 * The twelve count tiles are told apart by their icon. "Switches" carried the
 * people icon of the roles, and NAS and backups shared the database cylinder.
 */
test('every count tile has an icon of its own', function () {
    [$customer] = dashboardKunde();
    $this->actingAs(userWithPermissions(['server_viewAny']));

    $this->get(route('customer.dashboard', $customer))
        ->assertOk()
        ->assertViewHas('tiles', function (array $tiles) {
            $icons = array_column($tiles, 'icon', 'label');

            return count(array_unique($icons)) === count($icons)
                && $icons['Switches'] === 'svg.switch'
                && $icons['Backups'] !== $icons['NAS'];
        });
});

/**
 * On a phone the customer name, the PDF button and "neu erstellen" do not fit
 * in one row: the button broke into two lines and the link ran out of the
 * screen. The header wraps now, and the button itself stays on one line.
 */
test('the dashboard header wraps instead of squeezing the PDF button', function () {
    [$customer] = dashboardKunde();
    $this->actingAs(userWithPermissions(['server_viewAny', 'create_pdf']));

    $content = $this->get(route('customer.dashboard', $customer))->assertOk()->getContent();

    expect($content)
        ->toContain('flex flex-wrap items-center justify-between')
        ->toContain('inline-flex items-center gap-1.5 whitespace-nowrap');
});

/*
 * A system past its support end has not expired - it still runs, it just gets
 * no more updates. "abgelaufen" stays for what really expires (licences,
 * certificates, warranties).
 */
test('a past support end reads EOL, not expired', function () {
    [$customer, $site] = dashboardKunde();
    $this->actingAs(userWithPermissions(['server_viewAny']));

    $alt = OperatingSystem::factory()->create(['name' => 'Windows Server 2012 R2', 'eol_date' => now()->subYear()]);
    Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => $alt->id, 'name' => 'SRV-ALT']);

    $this->get(route('customer.dashboard', $customer))
        ->assertSeeInOrder(['SRV-ALT', 'EOL'])
        ->assertDontSee('abgelaufen');
});

test('domains and firewall subscriptions are among the deadlines, for browser and app', function () {
    [$customer, $site] = dashboardKunde();
    Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'bald.example', 'expiry_date' => now()->addDays(5)]);
    Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'spaeter.example', 'expiry_date' => now()->addYears(2)]);
    Firewall::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'FW-HH', 'subscription_until' => now()->subDay()]);

    $user = userWithPermissions(['domain_viewAny', 'firewall_viewAny']);
    $this->actingAs($user)->get(route('customer.dashboard', $customer))->assertOk()
        ->assertSeeInOrder(['Ablaufende Domains', 'bald.example', 'Ablaufende Subscriptions', 'FW-HH']);

    $deadlines = $this->withToken($user->createToken('App', ['mobil'], now()->addDay())->plainTextToken)
        ->getJson("/api/mobile/customers/{$customer->slug}/dashboard")->assertOk()->json('deadlines');
    expect(array_column($deadlines['domains'], 'name'))->toBe(['bald.example'])
        ->and(array_column($deadlines['subscriptions'], 'name'))->toBe(['FW-HH']);
});

test('deadlines of domains and firewalls need their right', function () {
    [$customer] = dashboardKunde();
    Domain::factory()->create(['customer_id' => $customer->id, 'expiry_date' => now()->addDays(5)]);

    $this->actingAs(userWithPermissions([]))->get(route('customer.dashboard', $customer))
        ->assertOk()->assertDontSee('Ablaufende Domains');
});

<?php

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\Firewall;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Site;
use App\Models\Team;
use App\Models\User;

test('Admin-Dashboard zeigt Statistik-Kacheln', function () {
    $adminRole = Role::factory()->create(['id' => Role::IS_ADMIN]);
    $admin = User::factory()->create(['role_id' => $adminRole->id]);
    $this->actingAs($admin);

    $this->get('/admin')
        ->assertStatus(200)
        ->assertSee('Administration')
        ->assertSee('Benutzer')
        ->assertSee('Kunden')
        ->assertSee('Rollen')
        ->assertSee('Dokumentiertes Inventar')
        ->assertSee('Läuft demnächst ab')
        ->assertSee('Letzte Aktivitäten')
        ->assertSee('Top-Kunden nach Geräten')
        ->assertSee('Aktivität (14 Tage)');
});

test('Admin-Dashboard zeigt global ablaufende Zertifikate/Lizenzen', function () {
    $adminRole = Role::factory()->create(['id' => Role::IS_ADMIN]);
    $admin = User::factory()->create(['role_id' => $adminRole->id]);
    $this->actingAs($admin);

    $customer = Customer::factory()->create(['name' => 'Beispiel GmbH']);
    Certificate::factory()->create([
        'customer_id' => $customer->id,
        'name' => 'Ablaufendes Wildcard',
        'expiry_date' => now()->addDays(10)->toDateString(),
    ]);

    $this->get('/admin')
        ->assertStatus(200)
        ->assertSee('Ablaufendes Wildcard')
        ->assertSee('Beispiel GmbH');
});

test('Nicht-Admin wird vom Admin-Dashboard abgewiesen', function () {
    $this->actingAs(userWithPermissions([]));

    $this->get('/admin')->assertStatus(403);
});

test('the admin dashboard warns of an operating system with the EOL deadline, not the contract one', function () {
    $this->actingAs(adminUser());
    Setting::setzen(Setting::FRIST_VERTRAEGE, 30);
    Setting::setzen(Setting::FRIST_EOL, 200);

    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $server = rackTestServer($customer, $site);
    $server->operatingSystem->update(['name' => 'Windows Server 2016', 'eol_date' => now()->addDays(100)->toDateString()]);

    $this->get('/admin')
        ->assertOk()
        ->assertSee('Windows Server 2016 (1 System)');
});

test('the admin dashboard shows no expiry of a customer hidden by teams', function () {
    $hidden = Customer::factory()->create();
    Certificate::factory()->create(['customer_id' => $hidden->id, 'name' => 'Verstecktes Zertifikat', 'expiry_date' => now()->addDays(5)->toDateString()]);
    $team = Team::create(['name' => 'Süd']);
    $team->members()->attach(User::factory()->create()->id);
    $hidden->teams()->attach($team->id, ['level' => 'full']);

    $this->actingAs(adminUser());
    $this->get('/admin')->assertOk()->assertDontSee('Verstecktes Zertifikat');
});

test('the admin dashboard lists firewall subscriptions, in English too', function () {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    Firewall::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'FW-Zentrale', 'subscription_until' => now()->addDays(5)->toDateString()]);

    $this->withHeaders(['Accept-Language' => 'en'])->get('/admin')
        ->assertOk()
        ->assertSee('FW-Zentrale')
        ->assertSee('Firewall subscription');
});

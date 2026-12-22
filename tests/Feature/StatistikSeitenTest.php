<?php

use App\Livewire\AdminAgentStats;
use App\Livewire\AdminDataGrowth;
use App\Livewire\AdminSystem;
use App\Livewire\AdminUsage;
use App\Models\AgentInstallation;
use App\Models\AgentToken;
use App\Models\Concerns\TracksChanges;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\IpAddress;
use App\Models\OperatingSystem;
use App\Models\Server;
use App\Models\Site;
use App\Support\AgentScript;
use App\Support\ObjectTypeLabel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

/*
 * Admin -> Statistik: System, Datenwachstum, Agenten, Nutzung - all behind
 * the right "Statistik sehen" (admin_stats).
 */

test('the nightly snapshot stores object counts per customer and in total, and system values', function () {
    $a = Customer::factory()->create();
    $b = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $a->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Debian 12']);
    Server::factory()->count(2)->create(['customer_id' => $a->id, 'site_id' => $site->id, 'operating_system_id' => $os->id]);
    Server::factory()->create(['customer_id' => $b->id, 'site_id' => Site::factory()->create(['customer_id' => $b->id])->id, 'operating_system_id' => $os->id]);

    $this->artisan('stats:snapshot')->assertSuccessful();
    // Same day again: overwritten, not doubled.
    $this->artisan('stats:snapshot')->assertSuccessful();

    $server = DB::table('statistik_werte')->where('kennzahl', 'server')->pluck('wert', 'customer_id');
    expect((int) $server[$a->id])->toBe(2)
        ->and((int) $server[$b->id])->toBe(1)
        ->and((int) $server[0])->toBe(3)
        ->and(DB::table('statistik_werte')->where('kennzahl', 'server')->count())->toBe(3)
        ->and(DB::table('statistik_werte')->where('kennzahl', 'dateien_bytes')->exists())->toBeTrue();
});

test('all statistics pages open with the statistics right', function (string $komponente) {
    $this->artisan('stats:snapshot');
    $this->actingAs(userWithPermissions(['admin_stats']));

    Livewire::test($komponente)->assertOk();
})->with([AdminSystem::class, AdminDataGrowth::class, AdminAgentStats::class, AdminUsage::class]);

test('without the statistics right the pages stay closed', function (string $route) {
    $this->actingAs(userWithPermissions(['admin_setting']));

    $this->get(route($route))->assertForbidden();
})->with(['admin.stats.system', 'admin.stats.data-growth', 'admin.stats.agents', 'admin.stats.usage']);

test('the agents page puts silent and outdated agents first', function () {
    $customer = Customer::factory()->create(['name' => 'Nordwind']);
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    [$token] = AgentToken::generateFor($customer, $site, 'T', now()->addYear());
    AgentInstallation::checkin($token, 'proxmox', 'ok-1', 'pve-ok', null, AgentScript::installerVersion('linux-agent.sh'), ['proxmox']);
    AgentInstallation::checkin($token, 'proxmox', 'alt-1', 'pve-alt', null, 'altversion', ['proxmox']);
    AgentInstallation::checkin($token, 'proxmox', 'still-1', 'pve-still', null, AgentScript::installerVersion('linux-agent.sh'), ['proxmox']);
    AgentInstallation::where('machine_id', 'still-1')->update(['last_seen_at' => now()->subDay()]);

    $this->actingAs(userWithPermissions(['admin_stats']));
    Livewire::test(AdminAgentStats::class)
        ->assertViewHas('summe', fn ($s) => $s['gesamt'] === 3 && $s['still'] === 1 && $s['veraltet'] === 1)
        ->assertViewHas('agenten', fn ($a) => $a->pluck('hostname')->all() === ['pve-still', 'pve-alt', 'pve-ok']);
});

test('the usage page counts sign-ins and changes', function () {
    $this->actingAs(userWithPermissions(['admin_stats']));
    $customer = Customer::factory()->create();
    Domain::factory()->create(['customer_id' => $customer->id]);

    Livewire::test(AdminUsage::class)
        ->assertViewHas('summe', fn ($s) => $s['aenderungen'] >= 1)
        ->set('zeitraum', '7')
        ->assertViewHas('aenderungenProTag', fn ($t) => count($t) === 7);
});

test('statistics and log call every logged kind by a German name', function () {
    // Whatever writes to the log needs a name - "IpAddress" is none.
    $nameless = collect(File::files(app_path('Models')))
        ->map(fn ($file) => 'App\\Models\\'.$file->getFilenameWithoutExtension())
        ->filter(fn ($class) => in_array(TracksChanges::class, class_uses_recursive($class), true))
        ->reject(fn ($class) => collect(config('custom.trashables'))->contains(fn ($e) => $e[0] === $class)
            || isset(config('custom.activity_types')[$class]));

    expect($nameless->values()->all())->toBe([])
        ->and(ObjectTypeLabel::for(IpAddress::class))->toBe('IP-Adresse');
});

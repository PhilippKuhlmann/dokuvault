<?php

use App\Models\AgentInstallation;
use App\Models\Backup;
use App\Models\BackupRun;
use App\Models\Cluster;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Server;
use App\Models\Team;
use App\Models\User;
use App\Models\VM;
use App\Support\CustomerAccess;
use Database\Seeders\LocalDatabaseSeeder;
use Database\Seeders\PermissionRoleSeeder;
use Illuminate\Support\Carbon;

test('nach dem Seeder gibt es jedes Admin-Recht genau einmal', function () {
    $this->seed(PermissionRoleSeeder::class);

    // Nicht nur "kein Absturz", sondern auch "kein Doppel": Zwei Zeilen mit
    // demselben Namen liessen sich in der Rollenverwaltung getrennt ankreuzen,
    // und welche das Gate trifft, waere Zufall.
    foreach (array_keys(array_merge(config('custom.admin_permissions'), config('custom.extra_permissions'))) as $name) {
        expect(Permission::where('name', $name)->count())->toBe(1, "Recht {$name} doppelt");
    }
});

test('nach dem Seeder hat die Admin-Rolle alle Rechte', function () {
    $this->seed(PermissionRoleSeeder::class);

    $admin = Role::find(Role::IS_ADMIN);

    // Die Migration weist die neuen Rechte nur zu, wenn die Rolle schon da ist.
    // Bei einer frischen Datenbank entsteht sie erst im Seeder - der muss sie
    // deshalb selbst mitgeben.
    foreach (array_keys(config('custom.admin_permissions')) as $name) {
        expect($admin->permissions()->where('name', $name)->exists())
            ->toBeTrue("Admin fehlt das Recht {$name}");
    }
});

test('der Demo-Datensatz enthaelt einen Proxmox-Cluster mit drei Knoten und VMs darauf', function () {
    // Der Cluster ist der Fall, fuer den es die Cluster-Doku gibt - ohne
    // Beispiel sieht man in der Demo nur leere Listen. Drei Knoten, weil ein
    // Ceph-Quorum genau daran haengt.
    $this->seed(LocalDatabaseSeeder::class);

    $cluster = Cluster::where('name', 'PVE-Cluster HH')->sole();
    expect($cluster->type)->toBe('ceph');
    expect(config('custom.cluster_types'))->toHaveKey($cluster->type);

    expect(Server::where('cluster_id', $cluster->id)->count())->toBe(3);

    // Am Cluster, nicht an einem Knoten: Im HA-Cluster wandert die VM zwischen
    // ihnen, ein fester Host waere nach der ersten Migration falsch.
    $vms = VM::where('cluster_id', $cluster->id)->get();
    expect($vms->count())->toBeGreaterThanOrEqual(2);
    expect($vms->whereNotNull('server_id'))->toBeEmpty();

    // Der Standort kommt vom Cluster (VM::booted), nicht aus dem Seeder-Array.
    expect($vms->pluck('site_id')->unique()->all())->toBe([$cluster->site_id]);
});

test('the demo shows every team level to the techniker login, the admin sees all', function () {
    $this->seed(LocalDatabaseSeeder::class);

    $techniker = User::where('username', 'techniker')->sole();
    $admin = User::where('username', 'admin')->sole();
    $levels = fn (User $user) => Customer::withoutGlobalScopes()->orderBy('id')->get()
        ->map(fn ($customer) => CustomerAccess::levelFor($user, $customer->id))->all();

    // Mustermann full, then read, read without passwords, hidden, open.
    expect(array_slice($levels($techniker), 0, 5))->toBe(['full', 'read', 'read_no_secrets', null, 'full'])
        ->and(array_unique($levels($admin)))->toBe(['full'])
        ->and(Team::count())->toBe(3);
});

test('demo agents only carry roles their kind can run', function () {
    $this->seed(LocalDatabaseSeeder::class);

    $agents = AgentInstallation::all();
    expect($agents)->not->toBeEmpty();

    // A role the kind does not know shows as a badge on the agent page
    // without a tick to switch it off - ct-unifi once claimed UniFi and
    // firewall, which only scripts run by hand report.
    foreach ($agents as $agent) {
        $available = array_keys(AgentInstallation::availableRoles($agent->kind));

        expect(array_diff($agent->roles ?? [], $available))->toBe([], $agent->hostname)
            ->and(array_diff(array_keys($agent->last_results ?? []), $available))->toBe([], $agent->hostname);
    }
});

test('demo backups name the day of their last successful run', function () {
    $this->seed(LocalDatabaseSeeder::class);

    $backups = Backup::has('runs')->get();
    expect($backups)->not->toBeEmpty();

    foreach ($backups as $backup) {
        $lastOk = BackupRun::where('backup_id', $backup->id)->where('status', 'ok')->max('finished_at');
        expect(Carbon::parse($backup->last_success)->toDateString())
            ->toBe(Carbon::parse($lastOk)->toDateString(), $backup->name);
    }
});

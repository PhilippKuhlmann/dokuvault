<?php

use App\Models\AgentInstallation;
use App\Models\AgentToken;
use App\Models\Certificate;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\OperatingSystem;
use App\Models\Setting;
use App\Models\Site;
use App\Models\User;
use App\Support\ExpiringItems;
use Carbon\CarbonInterface;

/**
 * ExpiringItems feeds the expiry mail from the console: no signed-in user,
 * no global scope - every limit has to come from the class itself.
 * (Team-hidden customers: TeamAdminTest.)
 */
function expiringCertificate(Customer $customer, string $name, int $days): Certificate
{
    return Certificate::factory()->create([
        'customer_id' => $customer->id, 'name' => $name,
        'expiry_date' => now()->addDays($days)->toDateString(),
    ]);
}

function silentAgent(Customer $customer, string $hostname, ?CarbonInterface $lastSeen): AgentInstallation
{
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    [$token] = AgentToken::generateFor($customer, $site);

    return AgentInstallation::forceCreate([
        'customer_id' => $customer->id, 'agent_token_id' => $token->id,
        'kind' => 'windows', 'machine_id' => $hostname, 'hostname' => $hostname,
        'detected' => [], 'roles' => [], 'last_seen_at' => $lastSeen,
    ]);
}

function expiringNames(User $user, array $kinds): array
{
    return ExpiringItems::forUser($user, $kinds)->pluck('name')->all();
}

test('contracts within the warning period are in, later ones are not', function () {
    $customer = Customer::factory()->create();
    $deadline = Setting::contractDeadline();
    expiringCertificate($customer, 'bald.example', $deadline);
    expiringCertificate($customer, 'spaeter.example', $deadline + 1);

    expect(expiringNames(userWithPermissions(['certificate_viewAny']), ['certificate']))
        ->toBe(['bald.example']);
});

test('a row says whether it is expired or due soon, with days and a highlight link', function () {
    $customer = Customer::factory()->create();
    $past = expiringCertificate($customer, 'abgelaufen.example', -3);
    expiringCertificate($customer, 'heute.example', 0);

    $rows = ExpiringItems::forUser(userWithPermissions(['certificate_viewAny']), ['certificate'])->keyBy('name');

    expect($rows['abgelaufen.example'])->toMatchArray(['kind' => 'contract', 'slug' => 'certificate', 'days' => -3, 'stage' => ExpiringItems::EXPIRED])
        ->and($rows['abgelaufen.example']['url'])->toContain('highlight='.$past->id)
        ->and($rows['heute.example'])->toMatchArray(['days' => 0, 'stage' => ExpiringItems::SOON]);
});

test('a kind that was not asked for or may not be seen stays out', function () {
    $customer = Customer::factory()->create();
    expiringCertificate($customer, 'zert.example', 5);
    Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'domain.example', 'expiry_date' => now()->addDays(5)->toDateString()]);

    $user = userWithPermissions(['certificate_viewAny', 'domain_viewAny']);
    expect(expiringNames($user, ['domain']))->toBe(['domain.example']);

    // Asked for, but without the right to the list: a mail must not tell more than the page.
    expect(expiringNames(userWithPermissions(['certificate_viewAny']), ['certificate', 'domain']))
        ->toBe(['zert.example']);
});

test('a user bound to a customer only gets that customer', function () {
    $own = Customer::factory()->create();
    $other = Customer::factory()->create();
    expiringCertificate($own, 'eigen.example', 5);
    expiringCertificate($other, 'fremd.example', 5);

    $login = userWithPermissions(['certificate_viewAny']);
    $login->update(['customer_id' => $own->id]);

    expect(expiringNames($login->fresh(), ['certificate']))->toBe(['eigen.example']);
});

test('warranties come per device kind with their own label and period', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Windows 11 Pro']);
    $deadline = Setting::warrantyDeadline();

    foreach (['PC-Bald' => $deadline, 'PC-Spaeter' => $deadline + 1] as $name => $days) {
        Computer::factory()->create([
            'customer_id' => $customer->id, 'site_id' => $site->id, 'operating_system_id' => $os->id,
            'name' => $name, 'warranty_until' => now()->addDays($days)->toDateString(),
        ]);
    }

    $rows = ExpiringItems::forUser(userWithPermissions(['computer_viewAny']), ['warranty']);

    expect($rows->pluck('name')->all())->toBe(['PC-Bald'])
        ->and($rows->first())->toMatchArray(['kind' => 'warranty', 'slug' => 'computer', 'label' => 'Garantie · Computer']);

    // Without "warranty" in the kinds the same right brings nothing.
    expect(expiringNames(userWithPermissions(['computer_viewAny']), ['certificate']))->toBe([]);
});

test('agents silent for longer than the threshold come with agent_manage only', function () {
    $customer = Customer::factory()->create();
    $hours = Setting::agentSilentHours();
    silentAgent($customer, 'STILL-PC', now()->subHours($hours + 1));
    silentAgent($customer, 'NIE-PC', null);
    silentAgent($customer, 'AKTIV-PC', now()->subHours($hours - 1));

    $rows = ExpiringItems::forUser(userWithPermissions(['agent_manage']), ['agent']);

    expect($rows->pluck('name')->sort()->values()->all())->toBe(['NIE-PC', 'STILL-PC'])
        ->and($rows->pluck('stage')->unique()->all())->toBe([ExpiringItems::SILENT]);

    expect(expiringNames(userWithPermissions([]), ['agent']))->toBe([]);
});

test('rows are sorted by customer, then by date', function () {
    $alpha = Customer::factory()->create(['name' => 'Alpha GmbH']);
    $beta = Customer::factory()->create(['name' => 'Beta GmbH']);
    expiringCertificate($beta, 'beta-frueh.example', 1);
    expiringCertificate($alpha, 'alpha-spaet.example', 20);
    expiringCertificate($alpha, 'alpha-frueh.example', -2);

    expect(expiringNames(userWithPermissions(['certificate_viewAny']), ['certificate']))
        ->toBe(['alpha-frueh.example', 'alpha-spaet.example', 'beta-frueh.example']);
});

test('archived and deleted customers are left alone', function () {
    $active = Customer::factory()->create();
    $archived = Customer::factory()->create(['archived_at' => now()]);
    $deleted = Customer::factory()->create();
    foreach (['aktiv.example' => $active, 'archiv.example' => $archived, 'geloescht.example' => $deleted] as $name => $customer) {
        expiringCertificate($customer, $name, 5);
    }
    $deleted->delete();

    expect(expiringNames(userWithPermissions(['certificate_viewAny']), ['certificate']))->toBe(['aktiv.example']);
});

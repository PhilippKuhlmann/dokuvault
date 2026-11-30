<?php

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// The demo: one shared admin for every visitor. Nothing a visitor does in the
// admin area may leave the documented accounts with less until the reset.

function demoTechniker(?Role $role = null): User
{
    $role ??= Role::factory()->create(['id' => (Role::max('id') ?? 0) + 100, 'name' => 'Techniker']);

    return User::factory()->create(['username' => 'techniker', 'role_id' => $role->id]);
}

beforeEach(fn () => config(['app.demo' => true]));

test('the role of a demo account stays as it is, a role of ones own does not', function () {
    $this->actingAs(adminUser());
    $role = Role::factory()->create(['id' => (Role::max('id') ?? 0) + 100, 'name' => 'Techniker']);
    demoTechniker($role);

    rolleSpeichern($role, ['name' => 'leer', 'permissions' => []])->assertHasErrors('demo');
    expect($role->fresh()->name)->toBe('Techniker');

    $own = Role::factory()->create(['id' => (Role::max('id') ?? 0) + 100, 'name' => 'Eigene']);
    rolleSpeichern($own, ['name' => 'Geändert', 'permissions' => []])->assertHasNoErrors();
    expect($own->fresh()->name)->toBe('Geändert');
});

test('outside the demo the role of techniker can be changed', function () {
    config(['app.demo' => false]);
    $this->actingAs(adminUser());
    $role = Role::factory()->create(['id' => (Role::max('id') ?? 0) + 100, 'name' => 'Techniker']);
    demoTechniker($role);

    rolleSpeichern($role, ['name' => 'Neu', 'permissions' => []])->assertHasNoErrors();
});

test('a demo account stays in its team, other members can change', function () {
    $admin = adminUser();
    $this->actingAs($admin);
    $techniker = demoTechniker();
    $other = User::factory()->create(['role_id' => $techniker->role_id]);
    $team = Team::create(['name' => 'Nord']);
    $team->members()->attach([$admin->id, $techniker->id, $other->id]);

    teamSpeichern($team, ['name' => 'Nord', 'members' => [$admin->id]])->assertHasErrors('members');
    expect($team->members()->pluck('users.id')->all())->toContain($techniker->id);

    teamSpeichern($team, ['name' => 'Nord', 'members' => [$admin->id, $techniker->id]])->assertHasNoErrors();
    expect($team->members()->pluck('users.id')->all())->not->toContain($other->id);
});

test('access to an existing customer may not hide it from a demo account', function () {
    $admin = adminUser();
    $this->actingAs($admin);
    $techniker = demoTechniker();
    $mine = Team::create(['name' => 'Besucher']);
    $mine->members()->attach($admin->id);
    $customer = Customer::factory()->create();

    kundeSpeichern($customer, ['name' => $customer->name, 'teams' => [$mine->id]])->assertHasErrors('teams');
    expect($customer->teams()->count())->toBe(0);

    // With techniker in the team nobody loses anything.
    $mine->members()->attach($techniker->id);
    kundeSpeichern($customer, ['name' => $customer->name, 'teams' => [$mine->id]])->assertHasNoErrors();
    expect($customer->teams()->count())->toBe(1);
});

test('a customer created by the visitor goes to their own team', function () {
    $admin = adminUser();
    $this->actingAs($admin);
    demoTechniker();
    $mine = Team::create(['name' => 'Besucher']);
    $mine->members()->attach($admin->id);

    kundeSpeichern(null, ['name' => 'Eigener Kunde', 'teams' => [$mine->id]])->assertHasNoErrors();
    expect(Customer::where('name', 'Eigener Kunde')->first()->teams()->count())->toBe(1);
});

test('certificates a customer account set up before check only public addresses', function () {
    $customer = Customer::factory()->create();
    $customerLogin = User::factory()->create(['customer_id' => $customer->id, 'role_id' => adminUser()->role_id]);
    $byCustomer = Certificate::factory()->create(['customer_id' => $customer->id]);
    $byStaff = Certificate::factory()->create(['customer_id' => $customer->id]);
    DB::table('certificates')->update(['check_public_only' => false]);

    activity()->performedOn($byCustomer)->causedBy($customerLogin)->event('created')->log('created');
    activity()->performedOn($byStaff)->causedBy(adminUser())->event('created')->log('created');

    (require database_path('migrations/2026_11_30_100000_backfill_certificate_check_public_only.php'))->up();

    expect($byCustomer->fresh()->check_public_only)->toBeTrue()
        ->and($byStaff->fresh()->check_public_only)->toBeFalse();
});

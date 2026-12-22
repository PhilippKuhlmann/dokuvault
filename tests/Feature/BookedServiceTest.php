<?php

use App\Livewire\CustomerServices;
use App\Models\BookedService;
use App\Models\Customer;
use App\Models\ManagedService;
use App\Models\Permission;
use App\Support\Admin\RoleAdministration;
use App\Support\CustomerTransfer\CustomerExport;
use App\Support\CustomerTransfer\CustomerImport;
use Database\Seeders\PermissionRoleSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

function book(Customer $customer, ManagedService $service): BookedService
{
    return BookedService::create(['customer_id' => $customer->id, 'managed_service_id' => $service->id]);
}

/* ---------------------------------------------------------------- Catalog */

test('a fresh installation offers the three usual services', function () {
    expect(ManagedService::orderBy('name')->pluck('name')->all())->toBe(['Backup-Prüfung', 'Monitoring', 'Patch-Management']);
});

test('the catalog is kept in the admin area, each name once', function () {
    $this->actingAs(userWithPermissions(['admin_catalog']));

    $this->post(route('admin.managedservice.store'), ['name' => 'Virenschutz', 'description' => 'EDR'])->assertRedirect(route('admin.managedservice.index'));
    $this->post(route('admin.managedservice.store'), ['name' => 'Virenschutz'])->assertSessionHasErrors('name');

    $service = ManagedService::where('name', 'Virenschutz')->sole();
    $this->patch(route('admin.managedservice.update', $service), ['name' => 'Virenschutz', 'description' => 'neu'])->assertSessionHasNoErrors();

    expect($service->fresh()->description)->toBe('neu');
    $this->get(route('admin.managedservice.index'))->assertOk()->assertSee('Leistungen')->assertSee('Virenschutz');
    $this->get(route('admin.managedservice.create'))->assertOk();
});

test('the catalog is closed without the right', function () {
    $this->actingAs(userWithPermissions(['bookedservice_view', 'bookedservice_manage']));

    $this->get(route('admin.managedservice.index'))->assertForbidden();
});

test('a service names who has it and who has not, and stays while somebody has it', function () {
    $this->actingAs(userWithPermissions(['admin_catalog']));
    $service = ManagedService::factory()->create();
    $with = Customer::factory()->create(['name' => 'Mit GmbH']);
    Customer::factory()->create(['name' => 'Ohne GmbH']);
    $booking = book($with, $service);

    $this->get(route('admin.managedservice.edit', $service))->assertOk()
        ->assertSeeInOrder(['Gebucht von', 'Mit GmbH', 'Nicht gebucht', 'Ohne GmbH'])
        ->assertDontSee('Endgültig löschen?');
    $this->delete(route('admin.managedservice.destroy', $service))->assertStatus(409);

    $booking->delete();
    $this->delete(route('admin.managedservice.destroy', $service))->assertRedirect();
    expect(ManagedService::whereKey($service->id)->exists())->toBeFalse();
});

/* ----------------------------------------------------------- Per customer */

test('services are ticked and unticked', function () {
    $customer = Customer::factory()->create();
    [$a, $b] = ManagedService::factory(2)->create();
    $this->actingAs(userWithPermissions(['bookedservice_view', 'bookedservice_manage']));

    $component = Livewire::test(CustomerServices::class, ['customer' => $customer])
        ->set("booked.{$a->id}", true)->call('save')->assertSee('Gespeichert.');

    expect(BookedService::sole()->only('customer_id', 'managed_service_id'))->toBe(['customer_id' => $customer->id, 'managed_service_id' => $a->id]);

    $component->set("booked.{$a->id}", false)->set("booked.{$b->id}", true)->call('save');

    expect(BookedService::sole()->managed_service_id)->toBe($b->id);
});

test('a tick is logged with the name, saving unchanged is not', function () {
    $customer = Customer::factory()->create();
    $service = ManagedService::factory()->create(['name' => 'Virenschutz']);
    $this->actingAs(userWithPermissions(['bookedservice_view', 'bookedservice_manage']));

    Livewire::test(CustomerServices::class, ['customer' => $customer])->set("booked.{$service->id}", true)->call('save')->call('save');

    $entries = Activity::where('subject_type', (new BookedService)->getMorphClass())->get();
    expect($entries)->toHaveCount(1)
        ->and($entries->first()->properties['objekt'])->toBe('Virenschutz');
});

test('who may only look sees yes or no and cannot save', function () {
    $customer = Customer::factory()->create();
    book($customer, ManagedService::factory()->create(['name' => 'Virenschutz']));
    $this->actingAs(userWithPermissions(['bookedservice_view']));

    Livewire::test(CustomerServices::class, ['customer' => $customer])
        ->assertSee('Virenschutz')->assertSee('Ja')->assertSee('Nein')->assertDontSee('type="checkbox"', false)
        ->call('save')->assertForbidden();
});

test('customer roles see the services, only admin and technicians decide them', function () {
    $roles = fn (string $right) => DB::table('permission_role')
        ->join('permissions', 'permissions.id', '=', 'permission_id')->join('roles', 'roles.id', '=', 'role_id')
        ->where('permissions.name', $right)->orderBy('roles.id')->pluck('roles.id')->all();

    // A new installation ...
    $this->seed(PermissionRoleSeeder::class);
    expect($roles('bookedservice_view'))->toBe([1, 10, 11, 12])
        ->and($roles('bookedservice_manage'))->toBe([1, 10]);

    // ... and one that gets the update.
    $rights = Permission::whereIn('name', ['bookedservice_view', 'bookedservice_manage'])->pluck('id');
    DB::table('permission_role')->whereIn('permission_id', $rights)->delete();
    $migration = require database_path('migrations/2026_12_20_200000_create_managed_services.php');
    $migration->down();
    $migration->up();
    expect($roles('bookedservice_view'))->toBe([1, 10, 11, 12])
        ->and($roles('bookedservice_manage'))->toBe([1, 10]);
});

test('a customer login stays with its own customer', function () {
    $own = Customer::factory()->create();
    $foreign = Customer::factory()->create();
    $user = userWithPermissions(['bookedservice_view', 'bookedservice_manage']);
    $user->forceFill(['customer_id' => $own->id])->save();
    $this->actingAs($user->fresh());

    Livewire::test(CustomerServices::class, ['customer' => $own])->assertOk();
    Livewire::test(CustomerServices::class, ['customer' => $foreign])->assertForbidden();
});

test('page and customer page show the services with the right only', function () {
    $customer = Customer::factory()->create();
    book($customer, ManagedService::factory()->create(['name' => 'Virenschutz']));

    $this->actingAs(userWithPermissions(['bookedservice_view']));
    $this->get(route('bookedservice.index', $customer))->assertOk()->assertSee('Virenschutz');
    $this->get(route('customer.dashboard', $customer))->assertOk()->assertSee('Virenschutz');

    $this->flushSession();
    $this->actingAs(userWithPermissions(['site_viewAny']));
    $this->get(route('bookedservice.index', $customer))->assertForbidden();
    $this->get(route('customer.dashboard', $customer))->assertOk()->assertDontSee('Virenschutz');
});

test('the app gets the names on the dashboard, null without the right', function (array $rights, ?array $expected) {
    $customer = Customer::factory()->create();
    book($customer, ManagedService::factory()->create(['name' => 'Virenschutz']));

    $this->withToken(userWithPermissions($rights)->createToken('App Test', ['mobil'], now()->addDay())->plainTextToken)
        ->getJson("/api/mobile/customers/{$customer->slug}/dashboard")->assertOk()->assertJsonPath('services', $expected);
})->with([[['bookedservice_view'], ['Virenschutz']], [['site_viewAny'], null]]);

test('export and import bring the ticks along and find the catalog again', function () {
    $customer = Customer::factory()->create();
    $service = ManagedService::factory()->create(['name' => 'Virenschutz']);
    book($customer, $service);
    $file = tempnam(sys_get_temp_dir(), 'services').'.zip';

    (new CustomerExport)->run($customer, 'geheim-genug-123', $file);
    $copy = (new CustomerImport)->run($file, 'geheim-genug-123', 'Kopie');
    unlink($file);

    expect(ManagedService::where('name', 'Virenschutz')->count())->toBe(1)
        ->and(BookedService::where('customer_id', $copy->id)->sole()->managed_service_id)->toBe($service->id);
});

test('the PDF lists the services for those who may see them', function () {
    $customer = Customer::factory()->create();
    book($customer, ManagedService::factory()->create(['name' => 'Virenschutz']));
    $html = function (array $rights) use ($customer) {
        View::share('pdfOwner', userWithPermissions($rights));

        try {
            return view('pdf.customer', ['customer' => $customer->fresh(), 'svgDir' => sys_get_temp_dir(), 'toc' => []])->render();
        } finally {
            View::share('pdfOwner', null);
        }
    };

    expect($html(['bookedservice_view']))->toContain('Virenschutz')
        ->and($html(['site_viewAny']))->not->toContain('Virenschutz');
});

test('the role form lists the services with the customer data, not under "others"', function () {
    $this->seed(PermissionRoleSeeder::class);
    [$matrix, $others] = RoleAdministration::matrix();
    $row = collect($matrix)->first(fn ($r) => $r['label'] === 'Gebuchte Leistungen');

    expect($row['gruppe'])->toBe('Kunde')
        ->and($row['perms']['viewAny']->name)->toBe('bookedservice_view')
        ->and($row['perms']['update']->name)->toBe('bookedservice_manage')
        ->and(collect($others)->pluck('name')->filter(fn ($n) => str_starts_with($n, 'bookedservice')))->toBeEmpty();
});

test('the customer dashboard names a booked service among the changes - with the right', function () {
    $customer = Customer::factory()->create();
    $service = ManagedService::factory()->create();
    $this->actingAs(userWithPermissions(['bookedservice_view']));
    book($customer, $service);

    $this->get(route('customer.dashboard', $customer))->assertOk()
        ->assertSee('Gebuchte Leistung')->assertSee(route('bookedservice.index', $customer));

    $this->flushSession();
    $this->actingAs(userWithPermissions([]));
    $this->get(route('customer.dashboard', $customer))->assertOk()->assertDontSee('Gebuchte Leistung');
});

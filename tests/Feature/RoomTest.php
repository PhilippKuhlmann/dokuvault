<?php

use App\Livewire\ObjectList;
use App\Livewire\ObjectModal;
use App\Models\Accesspoint;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Machine;
use App\Models\OperatingSystem;
use App\Models\PatchPanel;
use App\Models\Permission;
use App\Models\Rack;
use App\Models\Role;
use App\Models\Room;
use App\Models\Server;
use App\Models\Site;
use App\Support\CustomerTransfer\CustomerExport;
use App\Support\CustomerTransfer\CustomerImport;
use App\Support\ObjectForm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

/** Customer, two sites and a room at the first one. */
function roomFixture(): array
{
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id, 'name' => 'Hamburg']);
    $other = Site::factory()->create(['customer_id' => $customer->id, 'name' => 'München']);
    $room = Room::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'Serverraum', 'floor' => 'EG']);

    return [$customer, $site, $other, $room];
}

/** A server; its factory expects operating systems that only the seeder brings. */
function roomServer(array $values): Server
{
    return Server::factory()->create(['operating_system_id' => OperatingSystem::factory()->state(['name' => 'Debian 13'])] + $values);
}

/** A rack with the given devices mounted one above the other. */
function rackWith(Customer $customer, Site $site, ?Room $room, Model ...$devices): Rack
{
    $rack = Rack::create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room?->id, 'name' => 'Rack HH-01', 'height_units' => 42]);

    foreach ($devices as $i => $device) {
        $rack->items()->create(['side' => 'front', 'position' => $i + 1, 'height_units' => 1, 'device_type' => $device::class, 'device_id' => $device->id]);
    }

    return $rack;
}

test('every kind that can stand in a room has the column, the trait, the rule and - with a form - the field', function () {
    foreach (Room::CONTENTS as $slug => $class) {
        expect(Schema::hasColumn((new $class)->getTable(), 'room_id'))->toBeTrue("$slug: no column")
            ->and(method_exists($class, 'roomName'))->toBeTrue("$slug: no HasRoom");

        if ($form = config('forms.'.$slug)) {
            expect(collect($form['felder'])->firstWhere('name', 'room_id')['type'] ?? null)->toBe('raum', "$slug: no field")
                ->and((new $form['request'])->rules())->toHaveKey('room_id');
        }
    }

    // And the other way round: no column that the room does not list.
    $tables = collect(Schema::getTableListing(schemaQualified: false))
        ->filter(fn ($table) => Schema::hasColumn($table, 'room_id'))->sort()->values()->all();
    $listed = collect(Room::CONTENTS)->map(fn ($class) => (new $class)->getTable())->sort()->values()->all();

    expect($tables)->toBe($listed);
});

test('a device is saved with a room and without one', function () {
    [$customer, $site, , $room] = roomFixture();
    $this->actingAs(userWithPermissions(['accesspoint_viewAny', 'accesspoint_create']));

    $modal = fn (string $name, string $roomId) => Livewire::test(ObjectModal::class, ['typ' => 'accesspoint', 'customer' => $customer])
        ->call('neu')
        ->set('form.site_id', (string) $site->id)
        ->set('form.room_id', $roomId)
        ->set('form.name', $name)
        ->call('save')
        ->assertHasNoErrors();

    $modal('AP-01', (string) $room->id);
    $modal('AP-02', '');

    expect(Accesspoint::where('name', 'AP-01')->value('room_id'))->toBe($room->id)
        ->and(Accesspoint::where('name', 'AP-02')->value('room_id'))->toBeNull();
});

test('the form offers only the rooms of the chosen site and drops the room with the site', function () {
    [$customer, $site, $other, $room] = roomFixture();
    Room::factory()->create(['customer_id' => $customer->id, 'site_id' => $other->id, 'name' => 'Technikraum']);
    $this->actingAs(userWithPermissions(['computer_viewAny', 'computer_create']));

    Livewire::test(ObjectModal::class, ['typ' => 'computer', 'customer' => $customer])
        ->call('neu')
        ->assertSee('erst Standort wählen')
        ->assertDontSee('Serverraum (EG)')
        ->set('form.site_id', (string) $site->id)
        ->assertSee('Serverraum (EG)')
        ->assertDontSee('Technikraum')
        ->set('form.room_id', (string) $room->id)
        ->set('form.site_id', (string) $other->id)
        ->assertSet('form.room_id', '')
        ->assertSee('Technikraum')
        ->assertDontSee('Serverraum (EG)');
});

test('a room of another site or another customer is refused', function () {
    [$customer, , $other, $room] = roomFixture();
    [, , , $foreign] = roomFixture();
    $form = new ObjectForm('machine', $customer->id);

    foreach ([$room->id, $foreign->id] as $id) {
        expect(fn () => $form->validate(['site_id' => $other->id, 'room_id' => $id, 'name' => 'CNC']))
            ->toThrow(ValidationException::class);
    }
});

test('a missing room is added from the device form and selected', function () {
    [$customer, $site] = roomFixture();
    $this->actingAs(userWithPermissions(['computer_viewAny', 'computer_create', 'room_create']));

    Livewire::test(ObjectModal::class, ['typ' => 'computer', 'customer' => $customer])
        ->call('neu')
        ->set('form.site_id', (string) $site->id)
        ->set('newRoom', '')
        ->call('addRoom')
        ->assertHasErrors('newRoom')
        ->set('newRoom', 'Empfang')
        ->call('addRoom')
        ->assertSet('newRoom', null)
        ->assertSet('form.room_id', (string) Room::where('name', 'Empfang')->sole()->id)
        // The same name again: taken, not added a second time.
        ->set('newRoom', 'empfang')
        ->call('addRoom');

    expect(Room::where('customer_id', $customer->id)->count())->toBe(2)
        ->and(Room::where('name', 'Empfang')->value('site_id'))->toBe($site->id);
});

test('without the right no room is added from the device form', function () {
    [$customer, $site] = roomFixture();
    $this->actingAs(userWithPermissions(['computer_viewAny', 'computer_create']));

    Livewire::test(ObjectModal::class, ['typ' => 'computer', 'customer' => $customer])
        ->call('neu')
        ->set('form.site_id', (string) $site->id)
        ->assertDontSee('Neuer Raum')
        ->set('newRoom', 'Empfang')
        ->call('addRoom')
        ->assertForbidden();
});

test('a mounted device stands in the room of its rack unless it names its own', function () {
    [$customer, $site, , $room] = roomFixture();
    $own = Room::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'Keller']);
    $mounted = roomServer(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'SRV-01']);
    $explicit = roomServer(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'SRV-02', 'room_id' => $own->id]);
    rackWith($customer, $site, $room, $mounted, $explicit);

    expect($mounted->fresh()->roomName())->toBe('Serverraum (EG)')
        ->and($explicit->fresh()->roomName())->toBe('Keller')
        // The room says the same from its side.
        ->and($room->fresh(Room::contentRelations())->contents()->map->pluck('name')->map->all()->all())->toBe(['rack' => ['Rack HH-01'], 'server' => ['SRV-01']])
        ->and($own->fresh(Room::contentRelations())->contents()->map->pluck('name')->map->all()->all())->toBe(['server' => ['SRV-02']]);
});

test('whoever moves a device to another site leaves the room behind', function () {
    [$customer, $site, $other, $room] = roomFixture();
    $server = roomServer(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id]);

    // As an agent does it: the model, no form in between.
    $server->update(['name' => 'SRV-NEU']);
    expect($server->fresh()->room_id)->toBe($room->id);

    $server->update(['site_id' => $other->id]);
    expect($server->fresh()->room_id)->toBeNull();
});

test('correcting the site of a room takes along what stands in it', function () {
    [$customer, $site, $other, $room] = roomFixture();
    $server = roomServer(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id]);

    $room->update(['site_id' => $other->id]);

    expect($server->fresh()->site_id)->toBe($other->id)
        ->and($server->fresh()->room_id)->toBe($room->id);
});

test('a room in the trash is no room, does not block saving and comes back with its devices', function () {
    [$customer, $site, , $room] = roomFixture();
    $this->actingAs(userWithPermissions(['machine_viewAny', 'machine_update']));
    $machine = Machine::create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'CNC']);

    $room->delete();
    expect($machine->fresh()->roomName())->toBeNull();

    $room->restore();
    expect($machine->fresh()->roomName())->toBe('Serverraum (EG)');

    $room->delete();
    Livewire::test(ObjectModal::class, ['typ' => 'machine', 'customer' => $customer])
        ->call('bearbeiten', 'machine', $machine->id)
        ->assertSet('form.room_id', '')
        ->call('save')
        ->assertHasNoErrors();
});

test('the room card shows what stands in it - only kinds the user may list', function () {
    [$customer, $site, , $room] = roomFixture();
    Computer::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'PC-01']);
    Accesspoint::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'AP-01']);

    $this->actingAs(userWithPermissions(['room_viewAny', 'computer_viewAny']));

    $this->get(route('room.index', $customer))->assertOk()
        ->assertSee('Räume')->assertSee('Serverraum')->assertSee('PC-01')->assertDontSee('AP-01');
});

test('more rooms do not cost more queries', function () {
    [$customer, $site, , $room] = roomFixture();
    $this->actingAs(userWithPermissions(['room_viewAny', 'server_viewAny', 'rack_viewAny', 'computer_viewAny']));

    $fill = function (Room $room) use ($customer, $site) {
        rackWith($customer, $site, $room, roomServer(['customer_id' => $customer->id, 'site_id' => $site->id]));
        Computer::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id]);
    };
    $queries = function () use ($customer) {
        DB::flushQueryLog();
        DB::enableQueryLog();
        Livewire::test(ObjectList::class, ['typ' => 'room', 'customer' => $customer])->assertOk();

        return count(DB::getQueryLog());
    };

    $fill($room);
    $queries();
    $one = $queries();
    Room::factory(4)->create(['customer_id' => $customer->id, 'site_id' => $site->id])->each($fill);

    expect($queries())->toBeLessThanOrEqual($one + 2);
});

test('rack and patch panel take a room in their forms', function () {
    [$customer, $site, $other, $room] = roomFixture();
    $this->actingAs(userWithPermissions(['rack_viewAny', 'rack_create', 'rack_update', 'patchpanel_viewAny', 'patchpanel_create', 'patchpanel_update']));

    $this->get(route('rack.create', $customer))->assertOk()->assertSee('Serverraum (EG)');
    $this->get(route('patchpanel.create', $customer))->assertOk()->assertSee('Serverraum (EG)');

    $rack = ['site_id' => $site->id, 'room_id' => $room->id, 'name' => 'Rack HH-01', 'height_units' => 42];
    $this->post(route('rack.store', $customer), $rack)->assertSessionHasNoErrors();
    $this->post(route('rack.store', $customer), ['site_id' => $other->id] + $rack)->assertSessionHasErrors('room_id');
    $this->post(route('rack.store', $customer), ['name' => 'Ohne Raum', 'room_id' => ''] + $rack)->assertSessionHasNoErrors();
    $this->post(route('patchpanel.store', $customer), ['site_id' => $site->id, 'room_id' => $room->id, 'name' => 'PF-01', 'port_count' => 24, 'height_units' => 1])->assertSessionHasNoErrors();

    expect(Rack::where('name', 'Rack HH-01')->sole()->room_id)->toBe($room->id)
        ->and(Rack::where('name', 'Ohne Raum')->sole()->room_id)->toBeNull()
        ->and(PatchPanel::sole()->room_id)->toBe($room->id);

    $this->get(route('rack.index', $customer))->assertOk()->assertSee('Serverraum (EG)');
    $this->get(route('rack.edit', [$customer, Rack::where('name', 'Rack HH-01')->sole()]))->assertOk()->assertSee('Serverraum (EG)');
});

test('a role that may edit sites may edit rooms after the update', function () {
    $role = Role::factory()->create();
    $site = Permission::where('name', 'site_update')->first() ?? Permission::forceCreate(['name' => 'site_update', 'description' => 'Site bearbeiten']);
    DB::table('permission_role')->insert(['permission_id' => $site->id, 'role_id' => $role->id]);

    $migration = require database_path('migrations/2026_12_20_100100_add_room_permissions.php');
    $migration->up();
    $migration->up();

    $names = DB::table('permission_role')->join('permissions', 'permissions.id', '=', 'permission_role.permission_id')
        ->where('role_id', $role->id)->where('permissions.name', 'like', 'room%')->pluck('permissions.name')->all();

    expect($names)->toBe(['room_update']);
});

test('the app chooses a room in the form and sees it on the device', function () {
    [$customer, $site, $other, $room] = roomFixture();
    $server = roomServer(['customer_id' => $customer->id, 'site_id' => $site->id]);
    $user = userWithPermissions(['server_viewAny', 'server_update']);
    $api = fn () => $this->withToken($user->createToken('App Test', ['mobil'], now()->addDay())->plainTextToken);
    $value = fn () => collect($api()->getJson("/api/mobile/objects/server/{$server->id}")->assertOk()->json('groups'))
        ->pluck('fields')->flatten(1)->firstWhere('name', 'room_id')['value'] ?? null;

    $field = collect($api()->getJson("/api/mobile/objects/server/{$server->id}/form")->assertOk()->json('fields'))->firstWhere('name', 'room_id');
    expect($field['kind'])->toBe('auswahl')
        ->and($field['required'])->toBeFalse()
        ->and(collect($field['options'])->firstWhere('value', (string) $room->id)['label'])->toContain('Serverraum (EG)')
        ->and($value())->toBeNull();

    $api()->patchJson("/api/mobile/objects/server/{$server->id}", ['room_id' => (string) $room->id])->assertOk();
    expect($value())->toBe('Serverraum (EG)');

    // An app that knows no rooms moves the server: no error, the room stays behind.
    $api()->patchJson("/api/mobile/objects/server/{$server->id}", ['site_id' => (string) $other->id])->assertOk();
    expect($server->fresh()->room_id)->toBeNull();

    $api()->patchJson("/api/mobile/objects/server/{$server->id}", ['room_id' => (string) $room->id])->assertUnprocessable()->assertJsonValidationErrors('room_id');
});

test('the app gets the room of a rack and keeps it when it does not send one', function () {
    [$customer, $site, , $room] = roomFixture();
    $rack = rackWith($customer, $site, $room);
    $token = userWithPermissions(['rack_viewAny', 'rack_update'])->createToken('App Test', ['mobil'], now()->addDay())->plainTextToken;

    $this->withToken($token)->putJson("/api/mobile/customers/{$customer->slug}/racks/{$rack->id}", [
        'site_id' => $site->id, 'name' => 'Rack neu', 'height_units' => 42, 'location' => null, 'note' => null,
    ])->assertOk()->assertJsonPath('name', 'Rack neu')->assertJsonPath('room', ['id' => $room->id, 'name' => 'Serverraum (EG)']);
});

test('export and import bring the rooms along, pointing at the new ones', function () {
    [$customer, $site, , $room] = roomFixture();
    Computer::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'PC-01']);
    $file = tempnam(sys_get_temp_dir(), 'room').'.zip';

    (new CustomerExport)->run($customer, 'geheim-genug-123', $file);
    $copy = (new CustomerImport)->run($file, 'geheim-genug-123', 'Kopie');
    unlink($file);

    $copied = Computer::withoutGlobalScopes()->where('customer_id', $copy->id)->sole()->room()->withoutGlobalScopes()->sole();
    expect($copied->id)->not->toBe($room->id)
        ->and($copied->customer_id)->toBe($copy->id)
        ->and($copied->name)->toBe('Serverraum');
});

test('the PDF names the room, and has no rooms section where none exist', function () {
    [$customer, $site, , $room] = roomFixture();
    Computer::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'PC-01']);
    $html = function (Customer $customer) {
        View::share('pdfOwner', userWithPermissions(['room_viewAny', 'computer_viewAny', 'site_viewAny']));

        try {
            return view('pdf.customer', ['customer' => $customer, 'svgDir' => sys_get_temp_dir(), 'toc' => []])->render();
        } finally {
            View::share('pdfOwner', null);
        }
    };

    expect($html($customer->fresh()))->toContain('Räume')->toContain('Serverraum (EG)')
        ->and($html(Customer::factory()->create()))->not->toContain('Räume');
});

test('saving a device whose room lies in the trash does not take the room away', function () {
    [$customer, $site, , $room] = roomFixture();
    $this->actingAs(userWithPermissions(['machine_viewAny', 'machine_update']));
    $machine = Machine::create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'CNC']);
    $room->delete();

    Livewire::test(ObjectModal::class, ['typ' => 'machine', 'customer' => $customer])
        ->call('bearbeiten', 'machine', $machine->id)->set('form.name', 'CNC-2')->call('save')->assertHasNoErrors();
    $room->restore();
    expect($machine->fresh()->name)->toBe('CNC-2')->and($machine->fresh()->roomName())->toBe('Serverraum (EG)');

    // With the room in place, "no room" means no room.
    $machine->fresh()->update(['room_id' => null]);
    expect($machine->fresh()->room_id)->toBeNull();
});

test('moving a room takes along what lies in the trash', function () {
    [$customer, $site, $other, $room] = roomFixture();
    $machine = Machine::create(['customer_id' => $customer->id, 'site_id' => $site->id, 'room_id' => $room->id, 'name' => 'CNC']);
    $machine->delete();

    $room->update(['site_id' => $other->id]);
    $machine->restore();

    expect($machine->fresh()->site_id)->toBe($other->id)->and($machine->fresh()->room_id)->toBe($room->id);
});

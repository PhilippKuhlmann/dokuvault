<?php

use App\Livewire\Admin\CustomerList;
use App\Livewire\Admin\RoleList;
use App\Livewire\Admin\TeamList;
use App\Models\Customer;
use App\Models\Role;
use App\Models\Team;
use App\Support\CustomerAccess;
use Livewire\Livewire;

/*
 * The search fields of Admin -> Rollen, Teams and Kunden: they search while
 * typing, over the columns the page names, take % and _ literally, and
 * never bring back what the list would not show.
 */

test('the role list searches name and description', function () {
    $this->actingAs(userWithPermissions(['admin_role']));
    Role::factory()->create(['name' => 'Buchhaltung', 'description' => 'Rechnungen und Lizenzen']);
    Role::factory()->create(['name' => 'Werkstatt', 'description' => 'Geräte und Racks']);
    newestRecordMatchingNothing(fn () => Role::factory()->create(['name' => 'Zuletzt angelegt']));

    Livewire::test(RoleList::class)
        ->set('search', 'buch')->assertSee('Buchhaltung')->assertDontSee('Werkstatt')
        // The description counts as well.
        ->set('search', 'Racks')->assertSee('Werkstatt')->assertDontSee('Buchhaltung')
        ->set('search', '')->assertSee('Buchhaltung')->assertSee('Werkstatt');
});

test('the team list searches name and description', function () {
    $this->actingAs(userWithPermissions(['admin_team']));
    Team::create(['name' => 'Netzwerk-Team', 'description' => 'Firewalls und Switches']);
    Team::create(['name' => 'Service-Desk', 'description' => 'Erste Hilfe am Telefon']);
    newestRecordMatchingNothing(fn () => Team::create(['name' => 'Zuletzt angelegt']));

    Livewire::test(TeamList::class)
        ->set('search', 'netz')->assertSee('Netzwerk-Team')->assertDontSee('Service-Desk')
        ->set('search', 'Telefon')->assertSee('Service-Desk')->assertDontSee('Netzwerk-Team');
});

test('the customer list searches name, customer number and address', function () {
    $this->actingAs(userWithPermissions(['admin_customer']));
    Customer::factory()->create(['name' => 'Bäckerei Krume', 'customer_number' => 'K-1001']);
    $blitz = Customer::factory()->create(['name' => 'Autohaus Blitz', 'customer_number' => 'K-2002']);

    Livewire::test(CustomerList::class)
        ->set('search', 'krume')->assertSee('Bäckerei Krume')->assertDontSee('Autohaus Blitz')
        ->set('search', 'K-2002')->assertSee('Autohaus Blitz')->assertDontSee('Bäckerei Krume')
        // The address of the customer pages, /autohaus-blitz.
        ->set('search', $blitz->slug)->assertSee('Autohaus Blitz')->assertDontSee('Bäckerei Krume');
});

test('% and _ are searched as characters, not as wildcards', function () {
    $this->actingAs(userWithPermissions(['admin_customer', 'admin_role']));
    Customer::factory()->create(['name' => 'Rabatt 100% GmbH']);
    Customer::factory()->create(['name' => 'Ganz Normal AG']);
    Role::factory()->create(['name' => 'Kein_Unterstrich']);
    Role::factory()->create(['name' => 'Anderer Name']);
    newestRecordMatchingNothing(fn () => Role::factory()->create(['name' => 'Zuletzt angelegt']));

    Livewire::test(CustomerList::class)
        ->set('search', '%')->assertSee('Rabatt 100% GmbH')->assertDontSee('Ganz Normal AG');

    Livewire::test(RoleList::class)
        ->set('search', '_')->assertSee('Kein_Unterstrich')->assertDontSee('Anderer Name');
});

test('a customer hidden by teams is not found by the search either', function () {
    $user = userWithPermissions(['admin_customer']);
    $own = Team::create(['name' => 'Eigenes Team']);
    $own->members()->attach($user->id);
    $foreign = Team::create(['name' => 'Fremdes Team']);

    Customer::factory()->create(['name' => 'Sichtbar Suchtreffer'])->teams()->attach($own->id, ['level' => CustomerAccess::FULL]);
    Customer::factory()->create(['name' => 'Versteckt Suchtreffer'])->teams()->attach($foreign->id, ['level' => CustomerAccess::FULL]);

    $this->actingAs($user);

    Livewire::test(CustomerList::class)
        ->set('search', 'Suchtreffer')
        ->assertSee('Sichtbar Suchtreffer')
        ->assertDontSee('Versteckt Suchtreffer');
});

test('a new search starts again on page one', function () {
    $this->actingAs(userWithPermissions(['admin_customer']));
    Customer::factory()->count(30)->create();

    Livewire::test(CustomerList::class)
        ->call('gotoPage', 2)
        ->set('search', 'x')
        ->assertSet('paginators.page', 1);
});

test('the tile "Zuletzt hinzugefügt" names the newer of two entries from the same second', function () {
    $this->actingAs(userWithPermissions(['admin_role', 'admin_team']));
    $this->freezeTime();

    Role::factory()->create(['name' => 'Erste Rolle']);
    Role::factory()->create(['name' => 'Zweite Rolle']);
    Team::create(['name' => 'Erstes Team']);
    Team::create(['name' => 'Zweites Team']);

    Livewire::test(RoleList::class)->set('search', 'nichts davon')
        ->assertSee('Zweite Rolle')->assertDontSee('Erste Rolle');
    Livewire::test(TeamList::class)->set('search', 'nichts davon')
        ->assertSee('Zweites Team')->assertDontSee('Erstes Team');
});

test('an edit address with a slug instead of the id is a 404, not an error page', function () {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create(['name' => 'Blitz GmbH']);

    $this->get('/admin/customer/'.$customer->slug.'/edit')->assertNotFound();
    $this->get(route('admin.customer.edit', $customer->id))->assertOk();
});

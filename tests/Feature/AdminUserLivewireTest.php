<?php

use App\Livewire\Admin\UserForm;
use App\Livewire\Admin\UserList;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

/*
 * Admin -> Benutzer as Livewire pages. Livewire's later requests skip the
 * route's isAdmin guard; the AdminArea trait asks again on every request.
 */

test('a user without the right gets neither the list nor the form', function () {
    $this->actingAs(userWithPermissions(['server_viewAny']));

    Livewire::test(UserList::class)->assertForbidden();
    Livewire::test(UserForm::class)->assertForbidden();
});

test('a right taken away while the page is open stops the next action', function () {
    $delegate = userWithPermissions(['admin_user']);
    $target = userWithPermissions([]);
    $this->actingAs($delegate);

    $form = Livewire::test(UserForm::class, ['user' => $target])->set('name', 'Umbenannt');

    // Someone removes admin_user from the delegate's role meanwhile.
    $delegate->role->permissions()->detach(Permission::where('name', 'admin_user')->value('id'));
    $this->actingAs($delegate->fresh());

    $form->call('save')->assertForbidden();
    expect($target->fresh()->name)->not->toBe('Umbenannt');
});

test('the list searches and filters while typing', function () {
    $this->actingAs(adminUser());
    User::factory()->create(['name' => 'Rita Sander', 'username' => 'rsander']);
    User::factory()->create(['name' => 'Gesperrt Gustav', 'username' => 'ggustav', 'deactivated_at' => now()]);
    newestRecordMatchingNothing(fn () => User::factory()->create(['name' => 'Zuletzt angelegt', 'username' => 'zuletzt']));

    Livewire::test(UserList::class)
        ->set('search', 'rsan')->assertSee('Rita Sander')->assertDontSee('Gesperrt Gustav')
        ->set('search', '')->set('filter', 'locked')->assertSee('Gesperrt Gustav')->assertDontSee('Rita Sander');
});

test('deleting from the list goes through the same rules', function () {
    $this->actingAs(adminUser());
    $other = User::factory()->create(['name' => 'Weg Damit']);

    Livewire::test(UserList::class)->call('delete', $other->id)->assertHasNoErrors();
    expect(User::find($other->id))->toBeNull();

    // Oneself: refused, not deleted.
    Livewire::test(UserList::class)->call('delete', auth()->id())->assertForbidden();
    expect(User::find(auth()->id()))->not->toBeNull();
});

test('the user list costs the same few queries for 6 or 20 rows, teams included', function () {
    // A delegate: the ceilings (role rights, team levels) are checked per row.
    $delegate = userWithPermissions(['admin_bereich', 'admin_user']);
    $role = $delegate->role;
    $customers = Customer::factory()->count(3)->create();
    $team = Team::create(['name' => 'Nord']);
    $team->members()->attach($delegate->id);
    foreach ($customers as $customer) {
        $customer->teams()->attach($team->id, ['level' => 'full']);
    }

    $count = function (int $rows) use ($delegate, $role, $team, $customers) {
        User::where('id', '!=', $delegate->id)->delete();
        foreach (range(1, $rows) as $nr) {
            $user = User::factory()->create(['role_id' => $role->id, 'name' => 'Zeile '.$nr]);
            $team->members()->attach($user->id);
            // Customer logins, too: the actor's level on their customer.
            User::factory()->create(['role_id' => $role->id, 'customer_id' => $customers[$nr % 3]->id, 'name' => 'Kunde '.$nr]);
        }

        // Warm: settings and the like are cached after the first call.
        $this->actingAs($delegate)->get(route('admin.user.index'))->assertOk();

        $queries = 0;
        DB::listen(function () use (&$queries) {
            $queries++;
        });
        $this->actingAs($delegate)->get(route('admin.user.index'))->assertOk();

        return $queries;
    };

    $few = $count(3);
    $many = $count(10);

    expect($many)->toBe($few);
});

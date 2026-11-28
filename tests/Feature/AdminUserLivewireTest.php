<?php

use App\Livewire\Admin\UserForm;
use App\Livewire\Admin\UserList;
use App\Models\Permission;
use App\Models\User;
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

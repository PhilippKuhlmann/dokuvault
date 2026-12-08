<?php

use App\Livewire\AdminActivityLog;
use App\Livewire\AdminGeneral;
use App\Livewire\Concerns\AdminArea;
use App\Models\Permission;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\Livewire;

/*
 * Every Livewire page under /admin asks for its permission on every request,
 * not only when the page is first loaded - see AdminArea.
 */

test('every Livewire page under admin uses AdminArea', function () {
    $pages = collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'admin'))
        ->map(fn ($route) => $route->getAction('controller'))
        ->filter(fn ($class) => is_string($class) && class_exists($class) && is_subclass_of($class, Component::class))
        ->unique();

    expect($pages)->not->toBeEmpty();

    foreach ($pages as $page) {
        expect(in_array(AdminArea::class, class_uses_recursive($page), true))->toBeTrue("$page does not use AdminArea");
    }
});

test('an older admin page refuses a user without its permission', function () {
    // Inside the admin area (admin_stats), but without admin_activity.
    $this->actingAs(userWithPermissions(['admin_stats']));

    Livewire::test(AdminActivityLog::class)->assertForbidden();
});

test('a permission taken away while the page is open stops the next change', function () {
    $user = userWithPermissions(['admin_setting']);
    $this->actingAs($user);

    $page = Livewire::test(AdminGeneral::class);

    $user->role->permissions()->detach(Permission::where('name', 'admin_setting')->value('id'));
    $this->actingAs($user->fresh());

    $page->set('name', 'Übernommen')->assertForbidden();
});

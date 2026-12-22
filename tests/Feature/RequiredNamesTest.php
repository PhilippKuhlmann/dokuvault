<?php

use App\Livewire\ObjectModal;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Site;
use Livewire\Livewire;

test('a login and a mailbox need a name', function (string $type) {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(["{$type}_viewAny", "{$type}_create"]));

    Livewire::test(ObjectModal::class, ['typ' => $type, 'customer' => $customer])
        ->call('neu', $type)->call('save')->assertHasErrors('form.name');
})->with(['logingeneral', 'mailbox']);

// An agent creates computers before it knows their system - and then nobody
// could save one by hand without inventing one.
test('a computer is saved without an operating system', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $this->actingAs(userWithPermissions(['computer_viewAny', 'computer_create']));

    Livewire::test(ObjectModal::class, ['typ' => 'computer', 'customer' => $customer])
        ->call('neu', 'computer')->set('form.site_id', $site->id)->set('form.name', 'PC-01')
        ->call('save')->assertHasNoErrors();

    expect(Computer::sole()->operating_system_id)->toBeNull();
});

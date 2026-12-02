<?php

use App\Models\Customer;

test('user without admin role cannot access admin page', function () {
    $this->actingAs(userWithPermissions([]));

    $this->get('/admin')->assertStatus(403);
});

test('user with customer can only access assigned customer', function () {
    $customer = Customer::factory()->create();
    $user = userWithPermissions([]);
    $user->update(['customer_id' => $customer->id]);
    $this->actingAs($user);

    $customerTwo = Customer::factory()->create(['slug' => 'othercustomer']);

    $this->get($customer->slug)->assertStatus(200);
    $this->get($customerTwo->slug)->assertStatus(403);
});

test('user without customer can access all customer', function () {
    $this->actingAs(userWithPermissions([]));

    $customerOne = Customer::factory()->create(['slug' => 'customerone']);
    $customerTwo = Customer::factory()->create(['slug' => 'customertwo']);

    $this->get($customerOne->slug)->assertStatus(200);
    $this->get($customerTwo->slug)->assertStatus(200);
});

test('user with role admin can access everything', function () {
    $this->actingAs(adminUser());

    $customerOne = Customer::factory()->create(['slug' => 'customerone']);
    $customerTwo = Customer::factory()->create(['slug' => 'customertwo']);

    $this->get($customerOne->slug)->assertStatus(200);
    $this->get($customerTwo->slug)->assertStatus(200);
    $this->get('/admin')->assertStatus(200);
});

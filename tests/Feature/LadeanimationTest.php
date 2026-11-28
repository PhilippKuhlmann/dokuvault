<?php

use App\Models\Customer;

/*
 * While the next page loads, the content area shows a placeholder shaped
 * like it (resources/js/seitenwechsel.js, layouts/_skeletons.blade.php).
 */

test('every page carries the loading placeholders, one per kind of page', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['server_viewAny']));

    $html = $this->get(route('servermap.index', $customer))->assertOk()->getContent();
    foreach (['dashboard', 'cards', 'plan', 'rack', 'table', 'form', 'chart', 'search', 'page'] as $kind) {
        expect($html)->toContain('<template data-skeleton="'.$kind.'">');
    }

    // The admin area has its own layout - the same placeholders there.
    nutzerWechseln(adminUser());
    expect($this->get(route('admin.user.index'))->assertOk()->getContent())->toContain('<template data-skeleton="form">');
});

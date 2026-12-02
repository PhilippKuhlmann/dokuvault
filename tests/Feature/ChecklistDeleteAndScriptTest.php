<?php

use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\Customer;
use App\Support\ChecklistBuilder;
use Spatie\Activitylog\Models\Activity;

/*
 * Deleting a checklist and downloading its AD script - the two routes of the
 * checklist controller that had no test of their own: who may, and that a
 * checklist is only reached through its own customer.
 */

function plainOnboarding(Customer $customer): Checklist
{
    return app(ChecklistBuilder::class)->startOnboarding($customer, [
        'first_name' => 'Sophie', 'last_name' => 'Krämer',
        'reference_date' => '2026-11-16', 'drives' => [], 'options' => [],
    ], null);
}

test('IT moves a checklist to the trash, its steps stay with it', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);
    $steps = ChecklistItem::where('checklist_id', $checklist->id)->count();
    expect($steps)->toBeGreaterThan(0);

    $this->actingAs(userWithPermissions(['checklist_manage']))
        ->delete(route('checklist.destroy', [$customer, $checklist]))
        ->assertRedirect(route('checklist.index', $customer))
        ->assertSessionHas('success');

    expect(Checklist::find($checklist->id))->toBeNull()
        ->and(Checklist::onlyTrashed()->find($checklist->id))->not->toBeNull()
        // Kept for the way back: a restored checklist has all its ticks.
        ->and(ChecklistItem::where('checklist_id', $checklist->id)->count())->toBe($steps);
});

test('a checklist in the trash is listed there and comes back with its steps', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);
    $checklist->delete();

    $this->actingAs(userWithPermissions(['see_hidden', 'checklist_manage']));

    $this->get(route('trash.index', $customer))->assertOk()->assertSee('Sophie Krämer');
    $this->get(route('checklist.show', [$customer, $checklist->id]))->assertNotFound();

    $this->post(route('trash.restore', [$customer, 'checklist', $checklist->id]))->assertRedirect();

    expect(Checklist::find($checklist->id))->not->toBeNull();
    $this->get(route('checklist.show', [$customer, $checklist->id]))->assertOk();
});

test('only whoever may delete a checklist brings it back', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);
    $checklist->delete();

    $this->actingAs(userWithPermissions(['see_hidden', 'checklist_request']))
        ->post(route('trash.restore', [$customer, 'checklist', $checklist->id]))
        ->assertForbidden();

    expect(Checklist::find($checklist->id))->toBeNull();
});

test('the AD script of a checklist in the trash can no longer report back', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);
    $checklist->update(['username' => 's.kraemer']);
    $checklist->delete();

    $this->actingAs(userWithPermissions(['checklist_manage']))
        ->get(route('checklist.ad-script', [$customer, $checklist->id]))
        ->assertNotFound();
});

test('whoever only reports or approves cannot delete a checklist', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);

    $this->actingAs(userWithPermissions(['checklist_request', 'checklist_approve']))
        ->delete(route('checklist.destroy', [$customer, $checklist]))
        ->assertForbidden();

    expect(Checklist::find($checklist->id))->not->toBeNull();
});

test('a checklist is only deleted through its own customer', function () {
    $own = checklistCustomer();
    $other = Customer::factory()->create();
    $checklist = plainOnboarding($own);

    $this->actingAs(userWithPermissions(['checklist_manage']))
        ->delete(route('checklist.destroy', [$other, $checklist]))
        ->assertNotFound();

    expect(Checklist::find($checklist->id))->not->toBeNull();
});

test('without a username there is no script to download', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);
    $checklist->update(['username' => null]);

    $this->actingAs(userWithPermissions(['checklist_manage']))
        ->get(route('checklist.ad-script', [$customer, $checklist]))
        ->assertStatus(422);

    expect($checklist->fresh()->script_token_hash)->toBeNull();
});

test('the script download is logged with who and from where', function () {
    $customer = checklistCustomer();
    $checklist = plainOnboarding($customer);
    $user = userWithPermissions(['checklist_manage']);

    $this->actingAs($user)
        ->get(route('checklist.ad-script', [$customer, $checklist]))
        ->assertOk();

    $entry = Activity::where('event', 'checklist_script_download')->sole();
    expect($entry->causer_id)->toBe($user->id)
        ->and($entry->subject_id)->toBe($checklist->id)
        ->and($entry->properties['attributes']['IP'])->toBe('127.0.0.1');
});

test('the script of a checklist is only reached through its own customer', function () {
    $own = checklistCustomer();
    $other = Customer::factory()->create();
    $checklist = plainOnboarding($own);

    $this->actingAs(userWithPermissions(['checklist_manage']))
        ->get(route('checklist.ad-script', [$other, $checklist]))
        ->assertNotFound();

    expect($checklist->fresh()->script_token_hash)->toBeNull();
});

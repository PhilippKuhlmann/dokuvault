<?php

use App\Livewire\AdminBackupSettings;
use App\Livewire\AdminNotifications;
use App\Livewire\NetworkQuickCreate;
use App\Livewire\ObjectModal;
use App\Models\Customer;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;

/*
 * A refused field names its message (aria-describedby), so a screen reader
 * reads both together. The message used to be a text nearby: announced once,
 * and gone for whoever came back to the field.
 */

/** Every field marked as wrong names one message on the page - at least $atLeast of them. */
function expectErrorsLinked(string $html, int $atLeast = 1): void
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
    $xpath = new DOMXPath($dom);

    $fields = $xpath->query('//*[@aria-invalid="true"]');
    expect($fields->length)->toBeGreaterThanOrEqual($atLeast);

    foreach ($fields as $field) {
        $id = $field->getAttribute('aria-describedby');
        $messages = $xpath->query("//*[@id='{$id}']");

        expect($id)->not->toBe('')
            ->and($messages->length)->toBe(1, $id)
            ->and(trim($messages->item(0)->textContent))->not->toBe('')
            // On the hidden <select> it would reach nobody.
            ->and($field->getAttribute('aria-hidden'))->not->toBe('true');
    }
}

/** The form window with an error on every field, whatever its rules are. */
class RefusingObjectModal extends ObjectModal
{
    public function refuse(): void
    {
        foreach (config("forms.{$this->typ}.felder") as $field) {
            $this->addError($field['type'] === 'datei' ? 'datei' : 'form.'.$field['name'], 'Falsch.');
        }
    }
}

test('in the form window of every type', function (string $type) {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create();

    expectErrorsLinked(Livewire::test(RefusingObjectModal::class, ['typ' => $type, 'customer' => $customer])
        ->call('neu')->call('refuse')->html());
})->with(fn () => array_keys(require __DIR__.'/../../config/forms.php'));

test('two components on one page keep their messages apart', function () {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create();

    $message = fn () => str(Livewire::test(NetworkQuickCreate::class, ['customer' => $customer])->call('neu')->call('save')->html())
        ->match('/aria-describedby="([^"]+-description)"/')->value();

    expect($message())->toStartWith('error-')->not->toBe($message());
});

test('in the profile, where each form has its own error bag', function () {
    $user = adminUser();
    $this->actingAs($user);

    $html = $this->followingRedirects()->from(route('profile.edit'))
        ->put(route('password.update'), ['current_password' => 'wrong', 'password' => 'x', 'password_confirmation' => 'y'])
        ->assertOk()->getContent();

    expectErrorsLinked($html, 2);

    // "password" of another form on the same page stays unmarked.
    expect($html)->not->toMatch('/id="konto_loeschen_kennwort"[^>]*aria-invalid|aria-invalid[^>]*id="konto_loeschen_kennwort"/');
});

test('in a classic form, where the messages stand in a list', function (string $page, string $action, array $input) {
    $this->actingAs(adminUser());

    expectErrorsLinked($this->followingRedirects()->from(route($page))->post(route($action), $input)->assertOk()->getContent(), count($input));
})->with([
    'service' => ['admin.service.create', 'admin.service.store', ['name' => '', 'color' => 'blue']],
]);

test('in the mail and directory settings', function (string $page, string $action, array $input) {
    $this->actingAs(adminUser());

    expectErrorsLinked($this->followingRedirects()->from(route($page))->patch(route($action), $input)->assertOk()->getContent(), count($input));
})->with([
    'mail' => ['admin.mail.index', 'admin.mail.update', ['mail_port' => 'x', 'mail_username' => str_repeat('a', 300), 'mail_from_address' => 'x']],
    'directory' => ['admin.directory.index', 'admin.directory.update', ['port' => 'x']],
]);

test('in the backup settings', function () {
    $this->actingAs(adminUser());

    expectErrorsLinked(Livewire::test(AdminBackupSettings::class)
        ->set('form.backup_ziel_art', 'sftp')
        ->set('form.backup_ziel_host', '')
        ->set('form.backup_ziel_pfad', str_repeat('a', 300))
        ->set('form.backup_ziel_geheim_schluessel', str_repeat('a', 20001))
        ->call('save')->html(), 3);
});

test('a group of checkboxes names the message as a whole', function () {
    $this->actingAs(adminUser());

    $html = Livewire::test(AdminNotifications::class)->set('kinds', [])->assertHasErrors('kinds')->html();

    expect($html)->toMatch('/role="group"[^>]*aria-describedby="(error-[^"]+-kinds)"/')
        ->and(substr_count($html, '-kinds"'))->toBe(2);
});

test('without an error nothing is marked', function () {
    $this->withViewErrors([]);

    expect(Blade::render('<x-input.field name="host" /><x-input.text feld="host" /><x-input.fehler feld="host" />'))
        ->not->toContain('aria-');
});

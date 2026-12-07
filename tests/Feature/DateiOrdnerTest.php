<?php

use App\Livewire\FileList;
use App\Models\Customer;
use App\Models\File;
use App\Models\FileFolder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/** A file row without a real file on disk - the list does not read it. */
function ordnerDatei(Customer $customer, string $name, ?FileFolder $ordner = null): File
{
    return File::create([
        'customer_id' => $customer->id, 'file_folder_id' => $ordner?->id, 'name' => $name,
        'extension' => 'png', 'file_path' => $customer->slug.'/files/'.$name.'.png', 'size' => 100,
    ]);
}

test('ein Ordner wird angelegt und zeigt nur seine eigenen Dateien', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('neuerOrdner', 'VPN')
        ->call('createFolder')
        ->assertHasNoErrors();

    $vpn = FileFolder::where('customer_id', $customer->id)->sole();
    expect($vpn->name)->toBe('VPN')->and($vpn->parent_id)->toBeNull();

    ordnerDatei($customer, 'otp-mueller', $vpn);
    ordnerDatei($customer, 'Wartungsvertrag');

    // Oben: der Ordner und die lose Datei, nicht die im Ordner.
    Livewire::test(FileList::class, ['customer' => $customer])
        ->assertSee('VPN')
        ->assertSee('Wartungsvertrag.png')
        ->assertDontSee('otp-mueller.png')
        // Im Ordner: nur seine Datei.
        ->call('oeffnen', $vpn->id)
        ->assertSee('otp-mueller.png')
        ->assertDontSee('Wartungsvertrag.png');
});

test('Ordner lassen sich verschachteln, aber nicht beliebig tief', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    $liste = Livewire::test(FileList::class, ['customer' => $customer]);

    for ($i = 1; $i <= FileFolder::MAX_DEPTH; $i++) {
        $liste->set('neuerOrdner', "Ebene $i")->call('createFolder')->assertHasNoErrors();
        $liste->call('oeffnen', FileFolder::where('name', "Ebene $i")->sole()->id);
    }

    $liste->set('neuerOrdner', 'zu tief')->call('createFolder')->assertHasErrors('neuerOrdner');

    expect(FileFolder::count())->toBe(FileFolder::MAX_DEPTH)
        ->and(FileFolder::where('name', 'Ebene 3')->sole()->path()->pluck('name')->all())
        ->toBe(['Ebene 1', 'Ebene 2', 'Ebene 3']);
});

test('zwei Ordner gleichen Namens am selben Ort gibt es nicht', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    FileFolder::create(['customer_id' => $customer->id, 'name' => 'VPN']);

    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('neuerOrdner', 'vpn')
        ->call('createFolder')
        ->assertHasErrors('neuerOrdner');

    expect(FileFolder::count())->toBe(1);
});

test('ein Ordner laesst sich umbenennen', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_update']));

    $ordner = FileFolder::create(['customer_id' => $customer->id, 'name' => 'VNP']);

    Livewire::test(FileList::class, ['customer' => $customer])
        ->call('startRename', $ordner->id)
        ->set('umbenennenName', 'VPN')
        ->call('saveRename')
        ->assertHasNoErrors();

    expect($ordner->fresh()->name)->toBe('VPN');
});

test('nur ein leerer Ordner laesst sich loeschen', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_delete']));

    $voll = FileFolder::create(['customer_id' => $customer->id, 'name' => 'Voll']);
    $leer = FileFolder::create(['customer_id' => $customer->id, 'name' => 'Leer']);
    ordnerDatei($customer, 'otp', $voll);

    // Im Papierkorb liegt eine Datei aus dem leeren Ordner: der Ordner gilt
    // trotzdem als leer, und die Datei kommt oben zurueck.
    $geloescht = ordnerDatei($customer, 'alt', $leer);
    $geloescht->delete();

    Livewire::test(FileList::class, ['customer' => $customer])
        ->call('deleteFolder', $voll->id)
        ->call('deleteFolder', $leer->id);

    expect(FileFolder::find($voll->id))->not->toBeNull()
        ->and(FileFolder::find($leer->id))->toBeNull()
        ->and(File::withTrashed()->find($geloescht->id)->file_folder_id)->toBeNull();
});

test('angehakte Dateien und Ordner werden verschoben', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_update']));

    $vpn = FileFolder::create(['customer_id' => $customer->id, 'name' => 'VPN']);
    $alt = FileFolder::create(['customer_id' => $customer->id, 'name' => 'Alt']);
    $a = ordnerDatei($customer, 'otp-a');
    $b = ordnerDatei($customer, 'otp-b');

    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('auswahlDateien', [(string) $a->id, (string) $b->id])
        ->set('auswahlOrdner', [(string) $alt->id])
        ->set('ziel', (string) $vpn->id)
        ->call('moveSelected')
        ->assertHasNoErrors()
        ->assertSet('auswahlDateien', []);

    expect($a->fresh()->file_folder_id)->toBe($vpn->id)
        ->and($b->fresh()->file_folder_id)->toBe($vpn->id)
        ->and($alt->fresh()->parent_id)->toBe($vpn->id);

    // Und zurueck nach oben.
    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('auswahlDateien', [(string) $a->id])
        ->set('ziel', 'oben')
        ->call('moveSelected');

    expect($a->fresh()->file_folder_id)->toBeNull();
});

test('ein Ordner kommt nicht in sich selbst oder seinen Unterordner', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_update']));

    $oben = FileFolder::create(['customer_id' => $customer->id, 'name' => 'Oben']);
    $unten = FileFolder::create(['customer_id' => $customer->id, 'name' => 'Unten', 'parent_id' => $oben->id]);

    foreach ([$oben, $unten] as $ziel) {
        Livewire::test(FileList::class, ['customer' => $customer])
            ->set('auswahlOrdner', [(string) $oben->id])
            ->set('ziel', (string) $ziel->id)
            ->call('moveSelected');
    }

    expect($oben->fresh()->parent_id)->toBeNull();
});

test('Ordner und Dateien eines anderen Kunden bleiben unberuehrt', function () {
    $customer = Customer::factory()->create();
    $fremd = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_update', 'file_delete']));

    $fremdOrdner = FileFolder::create(['customer_id' => $fremd->id, 'name' => 'Fremd']);
    $fremdDatei = ordnerDatei($fremd, 'geheim');
    $eigen = FileFolder::create(['customer_id' => $customer->id, 'name' => 'Eigen']);

    // Eine fremde Datei mitverschieben: die Abfrage haelt sich an den Kunden.
    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('auswahlDateien', [(string) $fremdDatei->id])
        ->set('ziel', (string) $eigen->id)
        ->call('moveSelected');
    expect($fremdDatei->fresh()->file_folder_id)->toBeNull();

    // Ein fremder Ordner als Ziel, zum Loeschen, zum Oeffnen: 404.
    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('auswahlOrdner', [(string) $eigen->id])
        ->set('ziel', (string) $fremdOrdner->id)
        ->call('moveSelected')
        ->assertStatus(404);
    Livewire::test(FileList::class, ['customer' => $customer])->call('deleteFolder', $fremdOrdner->id)->assertStatus(404);
    Livewire::test(FileList::class, ['customer' => $customer])->call('oeffnen', $fremdOrdner->id)->assertStatus(404);

    expect(FileFolder::find($fremdOrdner->id))->not->toBeNull()
        ->and($eigen->fresh()->parent_id)->toBeNull();
});

test('ohne Bearbeiten-Recht kein Verschieben und kein Umbenennen', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    $ordner = FileFolder::create(['customer_id' => $customer->id, 'name' => 'VPN']);
    $datei = ordnerDatei($customer, 'otp');

    Livewire::test(FileList::class, ['customer' => $customer])
        ->set('auswahlDateien', [(string) $datei->id])
        ->set('ziel', (string) $ordner->id)
        ->call('moveSelected')
        ->assertForbidden();
    Livewire::test(FileList::class, ['customer' => $customer])->call('startRename', $ordner->id)->assertForbidden();

    expect($datei->fresh()->file_folder_id)->toBeNull();
});

test('die Suche findet Dateien in allen Ordnern und nennt den Ordner', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny']));

    $vpn = FileFolder::create(['customer_id' => $customer->id, 'name' => 'VPN']);
    $otp = FileFolder::create(['customer_id' => $customer->id, 'name' => 'OTP-Codes', 'parent_id' => $vpn->id]);
    ordnerDatei($customer, 'otp-mueller', $otp);

    Livewire::test(FileList::class, ['customer' => $customer])
        ->assertDontSee('otp-mueller.png')
        ->set('suche', 'mueller')
        ->assertSee('otp-mueller.png')
        ->assertSee('VPN › OTP-Codes');
});

test('ein Upload landet im gewaehlten Ordner und antwortet dem Skript mit JSON', function () {
    Storage::fake('local');
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    $ordner = FileFolder::create(['customer_id' => $customer->id, 'name' => 'OTP-Codes']);

    // Mehrfach-Upload: eine Anfrage je Datei, ohne Bezeichnung - jede
    // behaelt ihren Dateinamen.
    foreach (['otp-mueller.png', 'otp-schmidt.png'] as $name) {
        $this->postJson("/{$customer->slug}/file", [
            'file' => UploadedFile::fake()->image($name),
            'folder' => $ordner->id,
        ])->assertCreated();
    }

    expect(File::where('file_folder_id', $ordner->id)->orderBy('name')->pluck('name')->all())
        ->toBe(['otp-mueller', 'otp-schmidt']);
});

test('ein Upload in den Ordner eines anderen Kunden wird abgelehnt', function () {
    Storage::fake('local');
    $customer = Customer::factory()->create();
    $fremd = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    $fremdOrdner = FileFolder::create(['customer_id' => $fremd->id, 'name' => 'Fremd']);

    $this->postJson("/{$customer->slug}/file", [
        'file' => UploadedFile::fake()->image('x.png'),
        'folder' => $fremdOrdner->id,
    ])->assertNotFound();

    expect(File::count())->toBe(0)
        ->and(Storage::disk('local')->allFiles())->toBe([]);
});

test('gleichnamige Uploads ueberschreiben sich auf der Platte nicht', function () {
    Storage::fake('local');
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny', 'file_create']));

    // Mehrfach-Upload schickt viele Dateien in derselben Sekunde - der
    // Zeitstempel allein hielt zwei "qr.png" nicht auseinander.
    foreach ([1, 2] as $_) {
        $this->postJson("/{$customer->slug}/file", ['file' => UploadedFile::fake()->image('qr.png')])->assertCreated();
    }

    expect(Storage::disk('local')->allFiles())->toHaveCount(2);
});

test('die Ordnerzeile nennt ihren Inhalt auf Deutsch', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['file_viewAny']));

    $vpn = FileFolder::create(['customer_id' => $customer->id, 'name' => 'VPN']);
    FileFolder::create(['customer_id' => $customer->id, 'name' => 'OTP-Codes', 'parent_id' => $vpn->id]);
    ordnerDatei($customer, 'a', $vpn);
    ordnerDatei($customer, 'b', $vpn);

    // trans_choice greift ohne Schluessel in lang/de.json zur Ersatzsprache -
    // dann stand "2 files, 1 folder" in der deutschen Liste.
    $this->get("/{$customer->slug}/file")
        ->assertSee('2 Dateien, 1 Ordner')
        ->assertDontSee('files');
});

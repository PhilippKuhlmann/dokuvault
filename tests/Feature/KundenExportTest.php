<?php

use App\Models\Customer;
use App\Models\File;
use App\Models\FileFolder;
use App\Models\IpAddress;
use App\Models\LoginGeneral;
use App\Models\PdfExport;
use App\Support\CustomerTransfer\CustomerExport;
use App\Support\CustomerTransfer\CustomerImport;
use App\Support\CustomerTransfer\TransferFailed;
use App\Support\CustomerTransfer\TransferMap;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

/** Export and import in one go - the copy. */
function kopieVon(Customer $kunde, string $name = 'Kopie'): Customer
{
    $datei = exportDatei();
    (new CustomerExport)->run($kunde, 'geheim-genug-123', $datei);

    return (new CustomerImport)->run($datei, 'geheim-genug-123', $name);
}

test('ein Export kommt als neuer Kunde vollstaendig wieder herein', function () {
    $alt = exportKunde();
    $datei = exportDatei();
    $vorher = (new CustomerExport)->run($alt, 'geheim-genug-123', $datei);

    $neu = (new CustomerImport)->run($datei, 'geheim-genug-123', 'Mustermann Kopie');

    expect($neu->id)->not->toBe($alt->id)
        ->and($neu->slug)->toBe('mustermann-kopie');

    // Every table, row for row: the copy exports exactly like the original.
    $nachher = (new CustomerExport)->run($neu, 'egal-egal-egal', exportDatei());
    expect($nachher)->toBe($vorher)
        ->and(array_sum($vorher))->toBeGreaterThan(100);
});

test('Kennwoerter kommen lesbar an, mit dem Schluessel dieser Installation', function () {
    $alt = exportKunde();
    $neu = kopieVon($alt);

    $kennwoerter = fn (Customer $kunde) => LoginGeneral::withoutGlobalScopes()->where('customer_id', $kunde->id)
        ->orderBy('id')->get()->pluck('password')->filter()->values()->all();

    expect($kennwoerter($alt))->not->toBeEmpty()
        ->and($kennwoerter($neu))->toBe($kennwoerter($alt));
});

test('Verweise zeigen auf die neuen Zeilen, nicht auf die alten', function () {
    $alt = exportKunde();
    $neu = kopieVon($alt);

    // Polymorphic: every IP address hangs on a device of the new customer.
    $adressen = IpAddress::withoutGlobalScopes()->where('customer_id', $neu->id)->get();
    expect($adressen)->not->toBeEmpty();
    foreach ($adressen as $adresse) {
        expect($adresse->ipable()->withoutGlobalScopes()->first()?->customer_id)->toBe($neu->id);
    }

    // Plain foreign keys: no row of the copy points into the original.
    $map = new TransferMap;
    foreach ($map->tables() as $tabelle) {
        if (! Schema::hasColumn($tabelle, 'customer_id')) {
            continue;
        }
        foreach ($map->references($tabelle) as $spalte => $ziel) {
            if (! Schema::hasColumn($ziel, 'customer_id')) {
                continue;
            }
            $fremd = DB::table("{$tabelle} as quelle")->where('quelle.customer_id', $neu->id)
                ->join("{$ziel} as ziel", 'ziel.id', '=', "quelle.{$spalte}")
                ->where('ziel.customer_id', '!=', $neu->id)
                ->count();
            expect($fremd)->toBe(0, "{$tabelle}.{$spalte} zeigt in einen anderen Kunden");
        }
    }

    // Folders: the tree stands as before, Oben > Mitte > Unten.
    $otp = FileFolder::withoutGlobalScopes()->where('customer_id', $neu->id)->where('name', 'Test-Unten')->sole();
    expect($otp->parent->name)->toBe('Test-Mitte')
        ->and($otp->parent->parent->name)->toBe('Test-Oben')
        ->and($otp->parent->parent->customer_id)->toBe($neu->id);
});

test('Dateien liegen danach unter dem neuen Kunden', function () {
    $neu = kopieVon(exportKunde());

    $kopie = File::withoutGlobalScopes()->where('customer_id', $neu->id)->where('name', 'otp-mueller')->sole();

    expect($kopie->file_path)->toBe('kopie/files/otp-mueller.png')
        ->and(Storage::disk('local')->get($kopie->file_path))->toBe('PNG-Inhalt')
        ->and($kopie->folder->name)->toBe('Test-Unten');
});

test('Checklisten behalten ihre Laufwerke und Optionen', function () {
    $alt = exportKunde();
    $checkliste = DB::table('checklists')->where('customer_id', $alt->id)->first();
    $freigabe = DB::table('network_shares')->where('customer_id', $alt->id)->value('id');
    $option = DB::table('checklist_options')->where('customer_id', $alt->id)->value('id');
    expect($checkliste)->not->toBeNull()
        ->and($freigabe)->not->toBeNull()
        ->and($option)->not->toBeNull();
    DB::table('checklists')->where('id', $checkliste->id)->update([
        'request' => json_encode(['drives' => [$freigabe => 'rw'], 'options' => [$option]]),
    ]);

    $neu = kopieVon($alt);

    $request = json_decode(DB::table('checklists')->where('customer_id', $neu->id)->whereNotNull('request')->value('request'), true);
    $neueFreigabe = (int) array_key_first($request['drives']);

    expect(DB::table('network_shares')->where('id', $neueFreigabe)->value('customer_id'))->toBe($neu->id)
        ->and($request['drives'][$neueFreigabe])->toBe('rw')
        ->and(DB::table('checklist_options')->where('id', $request['options'][0])->value('customer_id'))->toBe($neu->id);
});

test('das Archiv ist ohne Kennwort nicht lesbar und verraet keine Dateinamen', function () {
    $datei = exportDatei();
    (new CustomerExport)->run(exportKunde(), 'geheim-genug-123', $datei);

    $zip = new ZipArchive;
    $zip->open($datei);
    $namen = collect(range(0, $zip->numFiles - 1))->map(fn ($i) => $zip->getNameIndex($i));

    expect($zip->getFromName('manifest.json'))->toBeFalse()
        ->and($zip->statName('manifest.json')['encryption_method'])->toBe(ZipArchive::EM_AES_256)
        ->and($namen->filter(fn ($n) => str_contains($n, 'otp')))->toBeEmpty()
        ->and($namen->filter(fn ($n) => str_contains($n, 'Mustermann')))->toBeEmpty();
});

test('ein falsches Kennwort legt nichts an', function () {
    $datei = exportDatei();
    (new CustomerExport)->run(exportKunde(), 'geheim-genug-123', $datei);
    $anzahl = Customer::withoutGlobalScopes()->count();

    expect(fn () => (new CustomerImport)->run($datei, 'falsch-falsch', 'Kopie'))
        ->toThrow(TransferFailed::class, 'Das Kennwort stimmt nicht.');
    expect(Customer::withoutGlobalScopes()->count())->toBe($anzahl);
});

test('ein Export aus einer neueren Version wird abgelehnt', function () {
    $datei = exportDatei();
    $zip = new ZipArchive;
    $zip->open($datei, ZipArchive::OVERWRITE);
    $zip->addFromString('manifest.json', json_encode([
        'format' => 1, 'schema' => '2099_01_01_000000_aus_der_zukunft', 'customer' => ['name' => 'X'],
    ]));
    $zip->close();

    expect(fn () => (new CustomerImport)->run($datei, 'egal', null))
        ->toThrow(TransferFailed::class, 'neueren DokuVault-Version');
});

test('ein Dateipfad im Archiv kommt nicht aus dem Kundenordner heraus', function () {
    Storage::fake('local');
    $datei = exportDatei();
    $zip = new ZipArchive;
    $zip->open($datei, ZipArchive::OVERWRITE);
    $zip->addFromString('manifest.json', json_encode(['format' => 1, 'schema' => null, 'customer' => ['name' => 'Boese']]));
    $zip->addFromString('files/1', 'x');
    $zip->addFromString('tables/files.json', json_encode([[
        'id' => 1, 'customer_id' => 1, 'name' => 'x', 'extension' => 'php',
        'file_path' => ['$file' => 'files/1', 'path' => 'files/../../branding/logo.php'],
    ]]));
    $zip->close();

    expect(fn () => (new CustomerImport)->run($datei, 'egal', null))->toThrow(TransferFailed::class);
    expect(Customer::withoutGlobalScopes()->where('name', 'Boese')->exists())->toBeFalse()
        ->and(Storage::disk('local')->exists('branding/logo.php'))->toBeFalse();
});

test('jede Id-Spalte einer mitreisenden Tabelle fuehrt an einen bekannten Ort', function () {
    // A new table with a customer_id travels by itself. What this guards:
    // that each of its id columns leads somewhere the import knows - else
    // the copy would point into the original customer.
    $map = new TransferMap;
    $bekannt = array_merge($map->tables(), array_keys(TransferMap::GLOBALS), ['customers']);
    $morphIds = array_column(TransferMap::MORPHS, 1);

    foreach ($map->tables() as $tabelle) {
        foreach (Schema::getColumns($tabelle) as $spalte) {
            $name = $spalte['name'];
            if (! str_ends_with($name, '_id') || $name === 'customer_id' || in_array($name, $morphIds, true)) {
                continue;
            }

            $ziel = $map->references($tabelle)[$name] ?? null;
            expect($ziel)->not->toBeNull("{$tabelle}.{$name}: kein Fremdschluessel und nicht in TransferMap::LOOSE");
            expect(in_array($ziel, $bekannt, true) || $spalte['nullable'])
                ->toBeTrue("{$tabelle}.{$name} zeigt auf {$ziel}, das nicht mitreist");
        }
    }
});

test('Admins laden den Export herunter und importieren ihn ueber die Seite', function () {
    $alt = exportKunde();
    $admin = adminUser();

    // Ordered here, made by the job - the test queue runs it at once.
    $this->actingAs($admin)->post(route('admin.customer.export', $alt->id), [
        'password' => 'geheim-genug-123', 'password_confirmation' => 'geheim-genug-123',
    ])->assertRedirect();
    $auftrag = PdfExport::withoutGlobalScopes()->archives()->sole();

    $antwort = $this->actingAs($admin)->get(route('admin.customer.export.download', $auftrag->id));
    $antwort->assertOk()->assertDownload('mustermann-'.now()->format('Y-m-d').'.dokuvault.zip');
    $kopie = exportDatei();
    file_put_contents($kopie, Storage::disk('local')->get($auftrag->path));

    expect(Activity::where('event', 'kunde_exportiert')->where('subject_id', $alt->id)->exists())->toBeTrue();

    $this->actingAs($admin)->get(route('admin.customer.import'))->assertOk()->assertSee('Kunde importieren');

    $this->actingAs($admin)->post(route('admin.customer.import.store'), [
        'archive' => new UploadedFile($kopie, 'export.zip', 'application/zip', null, true),
        'password' => 'geheim-genug-123',
        'name' => 'Mustermann aus Datei',
    ])->assertRedirect(route('admin.customer.index'));

    expect(Customer::where('name', 'Mustermann aus Datei')->exists())->toBeTrue();
});

test('ein kurzes oder ungleiches Kennwort exportiert nichts', function () {
    $alt = exportKunde();

    $this->actingAs(adminUser())->post(route('admin.customer.export', $alt->id), [
        'password' => 'kurz', 'password_confirmation' => 'kurz',
    ])->assertRedirect();
    expect(session('warnung'))->toContain('12');

    $this->actingAs(adminUser())->post(route('admin.customer.export', $alt->id), [
        'password' => 'geheim-genug-123', 'password_confirmation' => 'geheim-genug-124',
    ])->assertRedirect();

    expect(PdfExport::withoutGlobalScopes()->count())->toBe(0);
});

test('ein falsches Kennwort beim Import steht als Fehler auf der Seite', function () {
    $datei = exportDatei();
    (new CustomerExport)->run(exportKunde(), 'geheim-genug-123', $datei);

    $this->actingAs(adminUser())->from(route('admin.customer.import'))->post(route('admin.customer.import.store'), [
        'archive' => new UploadedFile($datei, 'export.zip', 'application/zip', null, true),
        'password' => 'daneben',
    ])->assertRedirect(route('admin.customer.import'))->assertSessionHasErrors(['archive' => 'Das Kennwort stimmt nicht.']);
});

test('nur Admins exportieren und importieren', function () {
    $alt = exportKunde();
    $techniker = userWithPermissions(['admin_customer']);

    $export = $this->actingAs($techniker)->post(route('admin.customer.export', $alt->id), [
        'password' => 'geheim-genug-123', 'password_confirmation' => 'geheim-genug-123',
    ]);
    expect($export->status())->toBeIn([302, 403])
        ->and($export->headers->get('content-disposition'))->toBeNull();

    expect($this->actingAs($techniker)->get(route('admin.customer.import'))->status())->toBeIn([302, 403]);
});

// Any text may look like a path. Only the columns that hold a stored file
// may bring one along, and only one of this customer.
test('a text field that reads like a path brings no file into the archive', function () {
    $customer = exportKunde();
    $other = Customer::factory()->create();
    Storage::disk('local')->put($customer->slug.'/pdf/geheim.pdf', 'x');
    Storage::disk('local')->put($other->slug.'/files/fremd.pdf', 'x');
    LoginGeneral::withoutGlobalScopes()->where('customer_id', $customer->id)->first()
        ->update(['description' => $customer->slug.'/pdf/geheim.pdf']);
    File::withoutGlobalScopes()->where('customer_id', $customer->id)->first()
        ->update(['file_path' => $customer->slug.'/../'.$other->slug.'/files/fremd.pdf']);

    $archive = exportDatei();
    (new CustomerExport)->run($customer, 'geheim-genug-123', $archive);
    $copy = (new CustomerImport)->run($archive, 'geheim-genug-123', 'Pfadkopie');

    $files = collect(Storage::disk('local')->allFiles($copy->slug))->map(fn ($f) => basename($f));
    expect($files)->not->toContain('geheim.pdf')->not->toContain('fremd.pdf')
        // The text itself arrives as it was.
        ->and(LoginGeneral::withoutGlobalScopes()->where('customer_id', $copy->id)->pluck('description'))
        ->toContain($customer->slug.'/pdf/geheim.pdf');
});

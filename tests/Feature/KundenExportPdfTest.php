<?php

use App\Jobs\ExportCustomerArchive;
use App\Livewire\Admin\CustomerList;
use App\Livewire\PdfExportStatus;
use App\Models\Customer;
use App\Models\File;
use App\Models\PdfExport;
use App\Support\CustomerTransfer\CustomerExport;
use App\Support\CustomerTransfer\CustomerImport;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

// ADR-0013: the export carries the PDF and the files under their names, so
// the customer can be handed it - and it is made in the background.
// exportKunde() and exportDatei() come from KundenExportTest.

/** The archive, opened with the password. */
function geoeffnet(string $datei, string $passwort = 'geheim-genug-123'): ZipArchive
{
    $zip = new ZipArchive;
    $zip->open($datei);
    $zip->setPassword($passwort);

    return $zip;
}

/** Dateien.zip out of the archive. */
function innereDateien(ZipArchive $zip): ZipArchive
{
    $pfad = tempnam(sys_get_temp_dir(), 'dv-inner-');
    file_put_contents($pfad, $zip->getFromName(CustomerExport::FILES_ZIP));
    $innen = new ZipArchive;
    $innen->open($pfad);

    return $innen;
}

/** Orders an export over the page, the way an admin does. */
function exportBestellen(Customer $kunde, array $mehr = [])
{
    return test()->post(route('admin.customer.export', $kunde->id), array_merge([
        'password' => 'geheim-genug-123', 'password_confirmation' => 'geheim-genug-123', 'with_pdf' => '1',
    ], $mehr));
}

/** The finished archive of the only export, as a file to open. */
function fertigesArchiv(): string
{
    $datei = exportDatei();
    file_put_contents($datei, Storage::disk('local')->get(PdfExport::withoutGlobalScopes()->archives()->sole()->path));

    return $datei;
}

test('das PDF liegt verschluesselt im Archiv, daneben eine offene Anleitung', function () {
    $kunde = exportKunde();
    $datei = exportDatei();
    (new CustomerExport)->run($kunde, 'geheim-genug-123', $datei, '%PDF-1.7 Inhalt');

    $offen = new ZipArchive;
    $offen->open($datei);
    expect($offen->getFromName(CustomerExport::PDF))->toBeFalse()
        ->and($offen->statName(CustomerExport::PDF)['encryption_method'])->toBe(ZipArchive::EM_AES_256);

    // The readme opens without the password - and says nothing about the customer.
    $liesmich = $offen->getFromName(CustomerExport::README);
    expect($liesmich)->toContain('7-Zip')
        ->and($liesmich)->not->toContain('Mustermann')
        ->and($liesmich)->not->toContain('otp-mueller')
        ->and($offen->statName(CustomerExport::README)['encryption_method'])->toBe(ZipArchive::EM_NONE);

    expect(geoeffnet($datei)->getFromName(CustomerExport::PDF))->toBe('%PDF-1.7 Inhalt');
});

test('die Dateien stehen in Dateien.zip unter ihren Namen und Ordnern', function () {
    $kunde = exportKunde();
    $datei = exportDatei();
    (new CustomerExport)->run($kunde, 'geheim-genug-123', $datei);

    $innen = innereDateien(geoeffnet($datei));
    expect($innen->getFromName('Dateien/Test-Oben/Test-Mitte/Test-Unten/otp-mueller.png'))->toBe('PNG-Inhalt');

    // Outside, Dateien.zip is encrypted and no name gives a file away.
    $aussen = new ZipArchive;
    $aussen->open($datei);
    $namen = collect(range(0, $aussen->numFiles - 1))->map(fn ($i) => $aussen->getNameIndex($i));
    expect($aussen->statName(CustomerExport::FILES_ZIP)['encryption_method'])->toBe(ZipArchive::EM_AES_256)
        ->and($namen->filter(fn ($n) => str_contains($n, 'otp') || str_contains($n, 'Test-')))->toBeEmpty();
});

test('zwei Dateien gleichen Namens im selben Ordner bleiben beide', function () {
    $kunde = exportKunde();
    foreach (['a', 'b'] as $nr) {
        Storage::disk('local')->put($kunde->slug."/files/doppelt-{$nr}.txt", "Inhalt {$nr}");
        File::create([
            'customer_id' => $kunde->id, 'name' => 'Vertrag', 'extension' => 'txt',
            'file_path' => $kunde->slug."/files/doppelt-{$nr}.txt",
        ]);
    }

    $datei = exportDatei();
    (new CustomerExport)->run($kunde, 'geheim-genug-123', $datei);
    $innen = innereDateien(geoeffnet($datei));

    expect([$innen->getFromName('Dateien/Vertrag.txt'), $innen->getFromName('Dateien/Vertrag (2).txt')])
        ->toEqualCanonicalizing(['Inhalt a', 'Inhalt b']);
});

test('der Import nimmt das PDF nicht als Datei mit', function () {
    $alt = exportKunde();
    $datei = exportDatei();
    (new CustomerExport)->run($alt, 'geheim-genug-123', $datei, '%PDF-1.7');

    $neu = (new CustomerImport)->run($datei, 'geheim-genug-123', 'Kopie');

    expect(File::withoutGlobalScopes()->where('customer_id', $neu->id)->count())
        ->toBe(File::withoutGlobalScopes()->where('customer_id', $alt->id)->count());
});

test('ein Export im alten Format 1 laesst sich weiter importieren', function () {
    Storage::fake('local');
    $datei = exportDatei();
    $zip = new ZipArchive;
    $zip->open($datei, ZipArchive::OVERWRITE);
    $zip->addFromString('manifest.json', json_encode(['format' => 1, 'schema' => null, 'customer' => ['name' => 'Alt GmbH']]));
    $zip->addFromString('files/1', 'alter Inhalt');
    $zip->addFromString('tables/files.json', json_encode([[
        'id' => 7, 'customer_id' => 3, 'name' => 'alt', 'extension' => 'txt',
        'file_path' => ['$file' => 'files/1', 'path' => 'files/alt.txt'],
    ]]));
    $zip->close();

    $neu = (new CustomerImport)->run($datei, 'egal', null);
    $pfad = File::withoutGlobalScopes()->where('customer_id', $neu->id)->value('file_path');

    expect($pfad)->toBe($neu->slug.'/files/alt.txt')
        ->and(Storage::disk('local')->get($pfad))->toBe('alter Inhalt');
});

test('der Export wird im Hintergrund bestellt, ein zweiter Klick setzt nichts Neues in Gang', function () {
    Queue::fake();
    $kunde = exportKunde();
    $this->actingAs(adminUser());

    exportBestellen($kunde)->assertRedirect();
    exportBestellen($kunde)->assertRedirect();

    Queue::assertPushed(ExportCustomerArchive::class, 1);
    Queue::assertPushed(ExportCustomerArchive::class, fn ($job) => $job instanceof ShouldBeEncrypted && $job->withPdf);

    $auftrag = PdfExport::withoutGlobalScopes()->sole();
    expect($auftrag->kind)->toBe(PdfExport::KIND_ARCHIVE)
        ->and($auftrag->status)->toBe(PdfExport::OFFEN)
        ->and(Activity::where('event', 'kunde_exportiert')->count())->toBe(1);
});

test('in der Datenbank-Warteschlange steht das Passwort nicht im Klartext', function () {
    config(['queue.default' => 'database']);
    $kunde = exportKunde();
    $this->actingAs(adminUser());

    exportBestellen($kunde)->assertRedirect();

    $nutzlast = DB::table('jobs')->value('payload');
    expect($nutzlast)->not->toBeNull()
        ->and($nutzlast)->not->toContain('geheim-genug-123');
});

test('der fertige Export enthaelt das PDF und gehoert nur dem Besteller', function () {
    $kunde = exportKunde();
    $this->actingAs(adminUser());

    exportBestellen($kunde);

    $auftrag = PdfExport::withoutGlobalScopes()->archives()->sole();
    expect($auftrag->status)->toBe(PdfExport::FERTIG)
        ->and($auftrag->path)->toStartWith('pdf-exports/'.$kunde->id.'/')
        ->and(substr((string) geoeffnet(fertigesArchiv())->getFromName(CustomerExport::PDF), 0, 4))->toBe('%PDF');

    $this->get(route('admin.customer.export.download', $auftrag->id))->assertOk();
    expect(Activity::where('event', 'kunde_export_heruntergeladen')->exists())->toBeTrue();

    // Another admin: not theirs. Not an admin at all: no way in.
    nutzerWechseln(adminUser());
    $this->get(route('admin.customer.export.download', $auftrag->id))->assertForbidden();
    nutzerWechseln(userWithPermissions(['admin_customer']));
    expect($this->get(route('admin.customer.export.download', $auftrag->id))->status())->toBeIn([302, 403]);
});

test('ohne Haken kommt kein PDF in den Export', function () {
    $kunde = exportKunde();
    $this->actingAs(adminUser());

    exportBestellen($kunde, ['with_pdf' => null]);

    expect(geoeffnet(fertigesArchiv())->locateName(CustomerExport::PDF))->toBeFalse();
});

test('auch ein geloeschter Kunde laesst sich vor dem endgueltigen Loeschen exportieren', function () {
    $kunde = exportKunde();
    $this->actingAs(adminUser());
    $kunde->delete();

    exportBestellen($kunde, ['with_pdf' => null])->assertRedirect();

    expect(PdfExport::withoutGlobalScopes()->archives()->sole()->status)->toBe(PdfExport::FERTIG);
});

test('ein Export erscheint beim Kunden nicht als PDF', function () {
    $kunde = exportKunde();
    $this->actingAs(adminUser());
    exportBestellen($kunde, ['with_pdf' => null]);
    $auftrag = PdfExport::withoutGlobalScopes()->archives()->sole();

    Livewire::test(PdfExportStatus::class, ['customer' => $kunde])
        ->assertSee('Ansehen und drucken')
        ->assertDontSee('PDF ansehen');
    $this->get(route('customer.pdf-download', [$kunde, $auftrag]))->assertNotFound();
});

test('die Kundenliste zeigt die eigenen Exporte zum Herunterladen', function () {
    $kunde = exportKunde();
    $this->actingAs(adminUser());
    exportBestellen($kunde, ['with_pdf' => null]);

    Livewire::test(CustomerList::class)
        ->assertSee('Deine Exporte')
        ->assertSee(route('admin.customer.export.download', PdfExport::withoutGlobalScopes()->sole()->id));

    // Someone else's exports stay out of the list.
    nutzerWechseln(adminUser());
    Livewire::test(CustomerList::class)->assertDontSee('Deine Exporte');
});

test('alte Exporte raeumt pdf:purge mitsamt Datei weg', function () {
    $kunde = exportKunde();
    $this->actingAs(adminUser());
    exportBestellen($kunde, ['with_pdf' => null]);
    $pfad = PdfExport::withoutGlobalScopes()->archives()->sole()->path;
    expect(Storage::disk('local')->exists($pfad))->toBeTrue();

    $this->travel(400)->days();
    $this->artisan('pdf:purge')->assertSuccessful();

    expect(PdfExport::withoutGlobalScopes()->count())->toBe(0)
        ->and(Storage::disk('local')->exists($pfad))->toBeFalse();
});

test('die Konsole exportiert mit PDF, auf Wunsch ohne', function () {
    $kunde = exportKunde();
    adminUser();
    $mit = exportDatei();
    $ohne = exportDatei();

    $this->artisan('customer:export', ['customer' => $kunde->slug, 'file' => $mit])
        ->expectsQuestion('Password for the archive', 'geheim-genug-123')
        ->expectsQuestion('Repeat the password', 'geheim-genug-123')
        ->assertSuccessful();
    $this->artisan('customer:export', ['customer' => $kunde->slug, 'file' => $ohne, '--without-pdf' => true])
        ->expectsQuestion('Password for the archive', 'geheim-genug-123')
        ->expectsQuestion('Repeat the password', 'geheim-genug-123')
        ->assertSuccessful();

    expect(substr((string) geoeffnet($mit)->getFromName(CustomerExport::PDF), 0, 4))->toBe('%PDF')
        ->and(geoeffnet($ohne)->locateName(CustomerExport::PDF))->toBeFalse();
});

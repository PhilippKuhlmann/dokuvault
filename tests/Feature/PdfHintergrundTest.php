<?php

use App\Jobs\GenerateCustomerPdf;
use App\Models\Customer;
use App\Models\PdfExport;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\Models\Activity;

/**
 * Die PDF-Ausgabe laeuft im Hintergrund.
 *
 * Gemessen: 370 MB und 15 Sekunden bei einem Kunden mit 40 Servern, 90 VMs und
 * 160 Computern - im Request war das erst eine Fehlerseite (Speicher) und dann
 * ein Rennen gegen das Zeitlimit.
 */
test('der Klick legt einen Auftrag an statt zu rendern', function () {
    Queue::fake();
    $this->actingAs(userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    $this->post(route('customer.view-pdf', $customer))
        ->assertRedirect(route('customer.documentation', [$customer, 'pdf' => PdfExport::where('customer_id', $customer->id)->value('id')]));

    Queue::assertPushed(GenerateCustomerPdf::class);
    expect(PdfExport::where('customer_id', $customer->id)->sole()->status)->toBe(PdfExport::OFFEN);
});

test('ein zweiter Klick erzeugt keinen zweiten Auftrag', function () {
    Queue::fake();
    $this->actingAs(userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    // Wer zweimal klickt, soll nicht zweimal denselben Berg Arbeit ausloesen.
    $this->post(route('customer.view-pdf', $customer));
    $this->post(route('customer.view-pdf', $customer));

    expect(PdfExport::where('customer_id', $customer->id)->count())->toBe(1);
    Queue::assertPushed(GenerateCustomerPdf::class, 1);
});

test('der Job erzeugt die Datei und haelt den Stand fest', function () {
    $this->actingAs(userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    $export = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => auth()->id(), 'status' => PdfExport::OFFEN,
    ]);

    // Remember every UUID the job hands out: one of them names its folder for
    // the rack SVGs. Parallel test processes render PDFs too, so "pdf-svg is
    // empty" would depend on what the others are doing at that moment.
    $uuids = [];
    Str::createUuidsUsing(function () use (&$uuids) {
        return $uuids[] = Uuid::uuid4();
    });

    try {
        (new GenerateCustomerPdf($export->id))->handle();
    } finally {
        Str::createUuidsNormally();
    }

    $export->refresh();

    expect($export->status)->toBe(PdfExport::FERTIG);
    expect($export->size)->toBeGreaterThan(1000);
    expect(Storage::disk('local')->exists($export->path))->toBeTrue();
    // The job's folder for the rack SVGs must be gone again.
    expect($uuids)->not->toBeEmpty();
    foreach ($uuids as $uuid) {
        expect(storage_path('app/pdf-svg/'.$uuid))->not->toBeDirectory();
    }
});

test('nur der Besteller darf das PDF laden', function () {
    $this->actingAs($besteller = userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    $export = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => $besteller->id, 'status' => PdfExport::OFFEN,
    ]);
    (new GenerateCustomerPdf($export->id))->handle();

    $this->get(route('customer.pdf-download', [$customer, $export]))->assertOk();

    // ...and that is in the log: the file carries every password.
    expect(Activity::where('event', 'pdf_heruntergeladen')
        ->where('causer_id', $besteller->id)->where('subject_id', $customer->id)->exists())->toBeTrue();

    // Das PDF enthaelt alle Zugangsdaten des Kunden - eine ID in der Adresse
    // darf nicht genuegen.
    $anderer = User::factory()->create(['role_id' => $besteller->role_id]);
    nutzerWechseln($anderer);
    $this->get(route('customer.pdf-download', [$customer, $export]))
        ->assertForbidden();
});

test('ein unfertiger Auftrag liefert keine Datei', function () {
    $this->actingAs($nutzer = userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    $export = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => $nutzer->id, 'status' => PdfExport::OFFEN,
    ]);

    $this->get(route('customer.pdf-download', [$customer, $export]))->assertNotFound();
});

test('der Aufraeumbefehl loescht alte Ausgaben mitsamt Datei', function () {
    $this->actingAs($nutzer = userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    Storage::disk('local')->put('pdf-exports/test.pdf', 'inhalt');

    $alt = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => $nutzer->id,
        'status' => PdfExport::FERTIG, 'path' => 'pdf-exports/test.pdf',
    ]);
    $alt->forceFill(['created_at' => now()->subHours(Setting::pdfStunden() + 1)])->save();

    $this->artisan('pdf:purge')->assertSuccessful();

    expect(PdfExport::find($alt->id))->toBeNull();
    expect(Storage::disk('local')->exists('pdf-exports/test.pdf'))->toBeFalse();
});

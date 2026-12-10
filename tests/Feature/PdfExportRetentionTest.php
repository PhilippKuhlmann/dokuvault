<?php

use App\Livewire\Admin\CustomerList;
use App\Livewire\PdfExportStatus;
use App\Models\Customer;
use App\Models\PdfExport;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

// Security audit finding: deleting the user who ordered a PDF export dropped
// the row through the database cascade, but left the file - every password
// of a customer in plain text - on disk for good, past the retention.

function exportWithFile(Customer $customer, ?int $userId = null, string $name = 'export.pdf'): PdfExport
{
    $path = "pdf-exports/{$customer->id}/{$name}";
    Storage::disk('local')->put($path, 'ALLE-KENNWOERTER');

    return PdfExport::create([
        'customer_id' => $customer->id,
        'user_id' => $userId ?? userWithPermissions(['create_pdf'])->id,
        'status' => PdfExport::FERTIG,
        'path' => $path,
    ]);
}

function ageFile(string $path, int $hours): void
{
    touch(Storage::disk('local')->path($path), now()->subHours($hours)->getTimestamp());
}

beforeEach(fn () => Storage::fake('local'));

test('deleting a user deletes the files of their exports', function () {
    $user = userWithPermissions(['create_pdf']);
    $export = exportWithFile(Customer::factory()->create(), $user->id);

    $user->delete();

    expect(PdfExport::find($export->id))->toBeNull();
    Storage::disk('local')->assertMissing($export->path);
});

test('deleting an export row deletes its file', function () {
    $export = exportWithFile(Customer::factory()->create());

    $export->delete();

    Storage::disk('local')->assertMissing($export->path);
});

test('a customer in the trash keeps its exports, the final delete removes them', function () {
    $customer = Customer::factory()->create();
    $export = exportWithFile($customer);

    $customer->delete();
    Storage::disk('local')->assertExists($export->path);

    $customer->forceDelete();
    Storage::disk('local')->assertMissing($export->path);
});

test('the purge also removes files without a row once they are past the retention', function () {
    $customer = Customer::factory()->create();
    $hours = Setting::pdfHours();

    $orphanOld = "pdf-exports/{$customer->id}/verwaist-alt.pdf";
    $orphanNew = "pdf-exports/{$customer->id}/verwaist-neu.pdf";
    Storage::disk('local')->put($orphanOld, 'X');
    Storage::disk('local')->put($orphanNew, 'X');
    ageFile($orphanOld, $hours + 2);

    $current = exportWithFile($customer, name: 'aktuell.pdf');
    ageFile($current->path, $hours + 2);

    $this->artisan('pdf:purge')->assertSuccessful();

    Storage::disk('local')->assertMissing($orphanOld);
    Storage::disk('local')->assertExists($orphanNew);
    // A file with a row is judged by the row's age, not the file's.
    Storage::disk('local')->assertExists($current->path);
});

test('an expired export is neither listed nor handed out, even before the purge ran', function () {
    $admin = adminUser();
    $customer = Customer::factory()->create();
    $pdf = exportWithFile($customer, $admin->id);
    $archive = exportWithFile($customer, $admin->id, 'export.zip');
    $archive->update(['kind' => PdfExport::KIND_ARCHIVE]);
    $this->actingAs($admin);

    $downloads = [
        route('customer.pdf-download', [$customer, $pdf, 'download' => 1]),
        route('admin.customer.export.download', $archive->id),
    ];

    Livewire::test(CustomerList::class)->assertSee('Deine Exporte');
    expect(Livewire::test(PdfExportStatus::class, ['customer' => $customer])->instance()->auftrag()?->id)->toBe($pdf->id);
    foreach ($downloads as $url) {
        $this->get($url)->assertOk();
    }

    $this->travel(Setting::pdfHours() + 1)->hours();

    Livewire::test(CustomerList::class)->assertDontSee('Deine Exporte');
    expect(Livewire::test(PdfExportStatus::class, ['customer' => $customer])->instance()->auftrag())->toBeNull();
    foreach ($downloads as $url) {
        $this->get($url)->assertStatus(410);
    }
});

test('the app gets no expired PDF either', function () {
    $admin = adminUser();
    $customer = Customer::factory()->create();
    $pdf = exportWithFile($customer, $admin->id);

    $token = $admin->createToken('App Test', ['mobil'], now()->addWeek())->plainTextToken;
    $url = "/api/mobile/customers/{$customer->slug}/pdf";

    $this->withToken($token)->getJson($url)->assertOk()->assertJsonPath('job.id', $pdf->id);
    $this->withToken($token)->get("$url/{$pdf->id}")->assertOk();

    $this->travel(Setting::pdfHours() + 1)->hours();

    $this->withToken($token)->getJson($url)->assertOk()->assertJsonPath('job', null);
    $this->withToken($token)->get("$url/{$pdf->id}")->assertStatus(410);
});

test('tests do not write into the real storage folder', function () {
    expect(config('filesystems.disks.local.root'))->not->toStartWith(base_path());
});

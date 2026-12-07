<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\PdfExport;
use App\Support\CustomerPdf;
use App\Support\CustomerTransfer\CustomerExport;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * A customer export with the PDF inside - in the background, like the PDF
 * alone (ADR-0013): a large customer needs minutes and hundreds of MB for
 * the PDF, more than a web request may take.
 *
 * The password of the archive travels with the job. ShouldBeEncrypted keeps
 * it out of the jobs table in plain text; it is gone with the job.
 */
class ExportCustomerArchive implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $timeout = 900;

    /** As with the PDF: a second attempt brings the same result, only later. */
    public int $tries = 1;

    public function __construct(
        public int $exportId,
        #[\SensitiveParameter] public string $password,
        public bool $withPdf = true,
    ) {}

    public function handle(): void
    {
        $export = PdfExport::withoutGlobalScopes()->with('user')->find($this->exportId);
        // Archived and deleted customers too: exporting one before deleting
        // it for good is what the export is for.
        $customer = $export ? Customer::withoutGlobalScopes()->withTrashed()->find($export->customer_id) : null;

        if (! $export || ! $customer) {
            return;
        }

        $this->mark(['status' => PdfExport::LAEUFT]);
        ini_set('memory_limit', '1G');

        $file = tempnam(sys_get_temp_dir(), 'dokuvault-export-');

        try {
            $pdf = $this->withPdf ? (new CustomerPdf)->render($customer, $export->user) : null;
            (new CustomerExport)->run($customer, $this->password, $file, $pdf);

            $path = 'pdf-exports/'.$customer->id.'/'
                .now()->format('Y-m-d_His').'_'.$export->id.'_export.zip';

            $stream = fopen($file, 'rb');
            Storage::disk('local')->writeStream($path, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }

            $this->mark([
                'status' => PdfExport::FERTIG,
                'path' => $path,
                'size' => filesize($file),
                'finished_at' => now(),
                'error' => null,
            ]);
        } catch (Throwable $e) {
            $this->mark([
                'status' => PdfExport::FEHLER,
                'error' => Str::limit($e->getMessage(), 300),
                'finished_at' => now(),
            ]);

            throw $e;
        } finally {
            @unlink($file);
        }
    }

    /**
     * Past the model, like the row was made: its guard asks for access to
     * the customer at the writing level, which a deleted customer has for
     * nobody - and a queue running inside a request has a user.
     */
    private function mark(array $values): void
    {
        PdfExport::withoutGlobalScopes()->whereKey($this->exportId)->update($values + ['updated_at' => now()]);
    }

    public function failed(Throwable $e): void
    {
        PdfExport::withoutGlobalScopes()->whereKey($this->exportId)
            ->where('status', '!=', PdfExport::FEHLER)
            ->update([
                'status' => PdfExport::FEHLER,
                'error' => Str::limit($e->getMessage(), 300),
                'finished_at' => now(),
            ]);
    }
}

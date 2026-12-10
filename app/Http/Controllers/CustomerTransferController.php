<?php

namespace App\Http\Controllers;

use App\Jobs\ExportCustomerArchive;
use App\Models\Customer;
use App\Models\PdfExport;
use App\Support\CustomerTransfer\CustomerImport;
use App\Support\CustomerTransfer\TransferFailed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Admin -> Kunden: a customer out as an encrypted archive, and back in as a
 * new customer (ADR-0012). Admin role only - the archive carries every
 * password of the customer in plain text, behind the password set here.
 *
 * Plain requests, not Livewire: the download is a file of any size, and the
 * upload would otherwise stop at Livewire's 12 MB for temporary files. The
 * export itself is made in the background (ExportCustomerArchive).
 */
class CustomerTransferController extends Controller
{
    /** At least this long - it is all that protects every password inside. */
    public const MIN_PASSWORD = 12;

    /**
     * Orders the export. It is made in the background (ADR-0013) and stands
     * under Admin -> Kunden for download once it is ready.
     */
    public function export(Request $request, int $customer): RedirectResponse
    {
        $validator = validator($request->all(), [
            'password' => ['required', 'string', 'min:'.self::MIN_PASSWORD, 'confirmed'],
        ], [], ['password' => __('Passwort')]);

        if ($validator->fails()) {
            session()->put('warnung', $validator->errors()->first());

            return back();
        }

        $model = Customer::includingArchived()->withTrashed()->findOrFail($customer);

        // Not while one for the same customer still runs - a second click
        // would set the same mountain of work going twice.
        $running = PdfExport::withoutGlobalScopes()->archives()->current()
            ->where('customer_id', $model->id)->where('user_id', $request->user()->id)
            ->whereIn('status', [PdfExport::OFFEN, PdfExport::LAEUFT])->exists();

        if (! $running) {
            // Past the model: its guard asks for access to the customer at
            // the writing level, and a deleted customer has none - the
            // export of one before deleting it for good is the point.
            $id = DB::table('pdf_exports')->insertGetId([
                'customer_id' => $model->id,
                'user_id' => $request->user()->id,
                'kind' => PdfExport::KIND_ARCHIVE,
                'status' => PdfExport::OFFEN,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            ExportCustomerArchive::dispatch($id, (string) $request->input('password'), $request->boolean('with_pdf'));

            // The fact of the export belongs in the log - every password of
            // the customer leaves the house with it.
            activity()
                ->event('kunde_exportiert')
                ->performedOn($model)
                ->causedBy($request->user())
                ->withProperties(['objekt' => $model->name, 'attributes' => ['IP' => $request->ip()]])
                ->log('Kunde exportiert');
        }

        return back()->with('success', __('Der Export wird erstellt – er steht gleich oben auf dieser Seite zum Herunterladen.'));
    }

    /** The finished archive - only to whoever ordered it. */
    public function download(Request $request, int $export): StreamedResponse
    {
        $job = PdfExport::withoutGlobalScopes()->archives()->findOrFail($export);

        abort_if($job->user_id !== $request->user()->id, 403);
        abort_unless($job->istFertig() && $job->path, 404);
        // Written by the job only, under the folder of its customer - checked
        // all the same, like the PDF download.
        abort_unless(str_starts_with($job->path, 'pdf-exports/'.$job->customer_id.'/'), 404);
        abort_if($job->isExpired() || ! Storage::disk('local')->exists($job->path), 410);

        $customer = Customer::withoutGlobalScopes()->withTrashed()->find($job->customer_id);

        activity()
            ->event('kunde_export_heruntergeladen')
            ->performedOn($customer)
            ->causedBy($request->user())
            ->withProperties(['objekt' => $customer?->name, 'attributes' => ['IP' => $request->ip()]])
            ->log('Kundenexport heruntergeladen');

        $name = Str::slug($customer?->name ?? 'kunde').'-'.$job->created_at->format('Y-m-d').'.dokuvault.zip';

        return Storage::disk('local')->download($job->path, $name, ['Content-Type' => 'application/zip']);
    }

    public function create(): View
    {
        return view('admin.customer.import');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'archive' => ['required', 'file'],
            'password' => ['required', 'string'],
            'name' => ['nullable', 'string', 'max:255'],
        ], [], [
            'archive' => __('Exportdatei'),
            'password' => __('Passwort'),
            'name' => __('Name'),
        ]);

        $import = new CustomerImport;

        try {
            $customer = $import->run($request->file('archive')->getRealPath(), $data['password'], $data['name'] ?? null);
        } catch (TransferFailed $e) {
            return back()->withInput($request->only('name'))->withErrors(['archive' => $e->getMessage()]);
        }

        if ($notes = $import->notes()) {
            session()->put('warnung', implode(' ', $notes));
        }

        return redirect()->route('admin.customer.index')
            ->with('success', __('„:name“ ist importiert.', ['name' => $customer->name]));
    }
}

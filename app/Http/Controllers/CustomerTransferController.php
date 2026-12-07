<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Support\CustomerTransfer\CustomerExport;
use App\Support\CustomerTransfer\CustomerImport;
use App\Support\CustomerTransfer\TransferFailed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Admin -> Kunden: a customer out as an encrypted archive, and back in as a
 * new customer (ADR-0012). Admin role only - the archive carries every
 * password of the customer in plain text, behind the password set here.
 *
 * Plain requests, not Livewire: the download is a file of any size, and the
 * upload would otherwise stop at Livewire's 12 MB for temporary files.
 */
class CustomerTransferController extends Controller
{
    /** At least this long - it is all that protects every password inside. */
    public const MIN_PASSWORD = 12;

    public function export(Request $request, int $customer): BinaryFileResponse|RedirectResponse
    {
        $validator = validator($request->all(), [
            'password' => ['required', 'string', 'min:'.self::MIN_PASSWORD, 'confirmed'],
        ], [], ['password' => __('Passwort')]);

        if ($validator->fails()) {
            session()->put('warnung', $validator->errors()->first());

            return back();
        }

        $model = Customer::includingArchived()->withTrashed()->findOrFail($customer);

        $file = tempnam(sys_get_temp_dir(), 'dokuvault-export-');
        (new CustomerExport)->run($model, (string) $request->input('password'), $file);

        // The fact of the export belongs in the log - every password of the
        // customer left the house with it.
        activity()
            ->event('kunde_exportiert')
            ->performedOn($model)
            ->causedBy($request->user())
            ->withProperties(['objekt' => $model->name, 'attributes' => ['IP' => $request->ip()]])
            ->log('Kunde exportiert');

        $name = Str::slug($model->name).'-'.now()->format('Y-m-d').'.dokuvault.zip';

        return response()->download($file, $name, ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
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

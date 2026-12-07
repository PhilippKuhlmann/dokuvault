<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\File;
use App\Models\FileFolder;
use App\Models\Setting;
use App\Support\CustomerAccess;
use App\Support\FileName;
use App\Support\StoragePath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Uploading, downloading and deleting files.
 *
 * The list itself is Livewire (App\Livewire\FileList) - it has search,
 * filters and sorting, and that cannot be built without a re-render.
 */
class FileController extends Controller
{
    /**
     * The page - the list in it is Livewire (App\Livewire\FileList). The
     * controller supplies only the layout, which needs the customer.
     */
    public function index(Customer $customer)
    {
        $this->authorize('viewAny', File::class);

        return view('file.index', compact('customer'));
    }

    /**
     * One file per request. Several files are sent one after another by the
     * page (dateiupload in resources/js/alpine/komponenten.js) - one request
     * with fifty files would hit PHP's max_file_uploads (20) and post_max_size
     * and lose the rest without a word.
     */
    public function store(Customer $customer, Request $request)
    {
        $this->authorize('create', File::class);

        // The display name is capped; for the storage path it is reduced to
        // harmless characters in FileName::fuer() - there together with the
        // extension, which comes from the browser just the same.
        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'max:'.Setting::uploadMaxKb(),
                'mimes:'.implode(',', Setting::fileFormats()),
            ],
            // Empty with several files: each keeps its own name.
            'name' => ['nullable', 'string', 'max:255'],
            'folder' => ['nullable', 'integer'],
        ], [], ['file' => __('Datei'), 'name' => __('Name')]);

        // The folder only of this customer - a foreign id lands at the top
        // level of nobody, it is refused.
        $folderId = null;
        if (filled($validated['folder'] ?? null)) {
            $folderId = FileFolder::where('customer_id', $customer->id)->findOrFail($validated['folder'])->id;
        }

        // Before the file is stored: the model guard would stop only the row
        // and leave the file behind (CustomerAccess level "read").
        CustomerAccess::assertWritable((int) $customer->id);
        $file = $request->file('file');
        $name = filled($validated['name'] ?? null)
            ? $validated['name']
            : Str::limit(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 255, '');
        $name = $name !== '' ? $name : __('Datei');
        $fileName = FileName::fuer($file, $name);
        $filePath = $file->storeAs($customer->slug.'/files', $fileName, 'local');

        $customer->files()->create([
            'file_folder_id' => $folderId,
            'file_path' => $filePath,
            'name' => $name,
            'extension' => FileName::extension($file),
            // Written along on upload: reading it from disk later would be a
            // file access per row of the list.
            'size' => $file->getSize(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true], 201);
        }

        return redirect()->route('file.index', array_filter([$customer, 'ordner' => $folderId]));
    }

    public function download(Customer $customer, File $file)
    {
        $this->authorize('viewAny', File::class);

        abort_unless(StoragePath::belongsTo($file->file_path, $customer, 'files'), 404);

        $name = $file->name.'.'.$file->extension;

        // nosniff: the browser should not interpret the content itself. With
        // "attachment" the file ends up in the download anyway, but the header
        // costs nothing and stands at the other output places too.
        return Storage::download($file->file_path, $name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Customer $customer, File $file)
    {
        $this->authorize('delete', File::class);
        CustomerAccess::assertWritable((int) $file->customer_id);

        // Into the trash: the file on disk stays until the trash is emptied
        // under Admin -> Papierkorb.
        $file->delete();

        return redirect('/'.$customer->slug.'/file');
    }
}

<?php

namespace App\Livewire;

use App\Livewire\Concerns\ScopedToCustomer;
use App\Models\Customer;
use App\Models\File;
use App\Models\FileFolder;
use App\Models\Setting;
use App\Support\CustomerAccess;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * The file list with folders, search, filters and sorting.
 *
 * It used to be a fixed list, oldest first. At a customer with a hundred
 * files "where is the maintenance contract from 2024?" was a paging exercise -
 * and the file uploaded last stood right at the back.
 *
 * Folders (FileFolder) are order in the database only, see docs/adr/0010.
 * Without a filter the list shows one folder; a search or filter looks
 * through all of them and names the folder of every hit.
 */
class FileList extends Component
{
    use ScopedToCustomer;
    use WithPagination;

    #[Locked]
    public int $customerId;

    /** Free text across label and extension. */
    #[Url(except: '')]
    public string $suche = '';

    /** Limit to one kind, PDFs only for instance. */
    #[Url(except: '')]
    public string $art = '';

    /** The last X days only. 0 means everything. */
    #[Url(except: 0)]
    public int $tage = 0;

    /** Sortierung: neueste, aelteste, name, groesse. */
    #[Url(except: 'neueste')]
    public string $sortierung = 'neueste';

    /** The open folder; null is the top level. */
    #[Url(except: null)]
    public ?int $ordner = null;

    /** Whether the row for a new folder stands at the top of the list. */
    public bool $ordnerFormular = false;

    /** Name field of "Neuer Ordner". */
    public string $neuerOrdner = '';

    /** The folder being renamed right now, and its name in the field. */
    public ?int $umbenennen = null;

    public string $umbenennenName = '';

    /**
     * Ticked rows. Files and folders apart: the ids come from two tables.
     *
     * @var array<int, string>
     */
    public array $auswahlDateien = [];

    /** @var array<int, string> */
    public array $auswahlOrdner = [];

    /** Target of "Verschieben nach": '' none chosen, 'oben' the top level, else a folder id. */
    public string $ziel = '';

    public function mount(Customer $customer): void
    {
        Gate::authorize('viewAny', File::class);
        $this->onlyOwnCustomer($customer->id);

        $this->customerId = $customer->id;
    }

    public function updated(string $eigenschaft): void
    {
        if (in_array($eigenschaft, ['suche', 'art', 'tage', 'sortierung'], true)) {
            $this->resetPage();
            $this->auswahlLeeren();
        }
    }

    /** Open a folder - null for the top level. */
    public function oeffnen(?int $id = null): void
    {
        $this->ordner = $id !== null ? $this->folder($id)->id : null;
        $this->reset(['suche', 'art', 'tage', 'umbenennen', 'umbenennenName', 'ordnerFormular', 'neuerOrdner']);
        $this->resetPage();
        $this->auswahlLeeren();
    }

    /** Show the row for a new folder at the top of the list. */
    public function startNewFolder(): void
    {
        Gate::authorize('create', File::class);

        $this->ordnerFormular = true;
        $this->neuerOrdner = '';
        $this->resetValidation('neuerOrdner');
    }

    public function cancelNewFolder(): void
    {
        $this->reset(['ordnerFormular', 'neuerOrdner']);
        $this->resetValidation('neuerOrdner');
    }

    public function createFolder(): void
    {
        Gate::authorize('create', File::class);
        CustomerAccess::assertWritable($this->customerId);

        $name = $this->checkedName($this->neuerOrdner, 'neuerOrdner', $this->ordner);

        $eltern = $this->ordner !== null ? $this->folder($this->ordner) : null;
        if ($eltern && $eltern->depth() >= FileFolder::MAX_DEPTH) {
            throw ValidationException::withMessages(['neuerOrdner' => __('Tiefer als :anzahl Ebenen geht es nicht.', ['anzahl' => FileFolder::MAX_DEPTH])]);
        }

        FileFolder::create([
            'customer_id' => $this->customerId,
            'parent_id' => $eltern?->id,
            'name' => $name,
        ]);

        $this->cancelNewFolder();
        $this->dispatch('notice', text: __('Ordner angelegt.'));
    }

    public function startRename(int $id): void
    {
        Gate::authorize('update', File::class);

        $this->umbenennen = $this->folder($id)->id;
        $this->umbenennenName = $this->folder($id)->name;
        $this->resetValidation('umbenennenName');
    }

    public function cancelRename(): void
    {
        $this->reset(['umbenennen', 'umbenennenName']);
        $this->resetValidation('umbenennenName');
    }

    public function saveRename(): void
    {
        Gate::authorize('update', File::class);
        abort_unless($this->umbenennen !== null, 404);

        $ordner = $this->folder($this->umbenennen);
        CustomerAccess::assertWritable($this->customerId);

        $ordner->update(['name' => $this->checkedName($this->umbenennenName, 'umbenennenName', $ordner->parent_id, $ordner->id)]);

        $this->cancelRename();
    }

    /**
     * Delete a folder - only an empty one.
     *
     * A folder holds nothing of its own; an empty one has nothing one could
     * want back, so it goes for good instead of into the trash (ADR-0010).
     * A full one would take its files along - they go one by one, into the
     * trash, as before.
     */
    public function deleteFolder(int $id): void
    {
        Gate::authorize('delete', File::class);

        $ordner = $this->folder($id);
        CustomerAccess::assertWritable($this->customerId);

        if (! $ordner->isEmpty()) {
            $this->dispatch('notice', text: __('Der Ordner ist nicht leer. Erst Dateien und Unterordner verschieben oder löschen.'));

            return;
        }

        // Files in the trash still point here; they come back at the top level.
        File::onlyTrashed()->where('file_folder_id', $ordner->id)->update(['file_folder_id' => null]);
        $ordner->delete();

        $this->auswahlOrdner = array_values(array_diff($this->auswahlOrdner, [(string) $id]));
        $this->dispatch('notice', text: __('Ordner gelöscht.'));
    }

    /** Tick every file and folder the page shows right now. */
    public function selectAll(): void
    {
        $this->auswahlDateien = $this->query()->paginate(Setting::listPageSize())->pluck('id')->map(fn ($id) => (string) $id)->all();
        $this->auswahlOrdner = $this->gefiltert() ? [] : $this->subfolders()->pluck('id')->map(fn ($id) => (string) $id)->all();
    }

    public function auswahlLeeren(): void
    {
        $this->reset(['auswahlDateien', 'auswahlOrdner', 'ziel']);
    }

    /**
     * Move what is ticked into one folder.
     *
     * Files change a column, not a path on disk. A folder may not go into
     * itself or below itself, and not deeper than MAX_DEPTH with what it
     * carries - those stay where they are and are named.
     */
    public function moveSelected(): void
    {
        Gate::authorize('update', File::class);
        CustomerAccess::assertWritable($this->customerId);

        if ($this->ziel === '') {
            throw ValidationException::withMessages(['ziel' => __('Bitte ein Ziel wählen.')]);
        }

        $ziel = $this->ziel === 'oben' ? null : $this->folder((int) $this->ziel);
        $zielTiefe = $ziel?->depth() ?? 0;

        $dateien = File::where('customer_id', $this->customerId)->whereIn('id', $this->auswahlDateien)->get();
        foreach ($dateien as $datei) {
            $datei->update(['file_folder_id' => $ziel?->id]);
        }

        $verschoben = $dateien->count();
        $abgelehnt = [];

        foreach (FileFolder::where('customer_id', $this->customerId)->whereIn('id', $this->auswahlOrdner)->get() as $ordner) {
            if ($ziel && $ordner->containsOrIs($ziel)) {
                $abgelehnt[] = $ordner->name;

                continue;
            }
            if ($zielTiefe + $this->subtreeHeight($ordner) > FileFolder::MAX_DEPTH) {
                $abgelehnt[] = $ordner->name;

                continue;
            }
            if ($this->nameTaken($ordner->name, $ziel?->id, $ordner->id)) {
                $abgelehnt[] = $ordner->name;

                continue;
            }
            $ordner->update(['parent_id' => $ziel?->id]);
            $verschoben++;
        }

        $this->auswahlLeeren();

        $text = $verschoben === 1 ? __('Ein Eintrag verschoben.') : __(':anzahl Einträge verschoben.', ['anzahl' => $verschoben]);
        if ($abgelehnt) {
            $text .= ' '.__('Nicht verschoben: :namen', ['namen' => implode(', ', $abgelehnt)]);
        }
        $this->dispatch('notice', text: $text);
    }

    public function clearFilters(): void
    {
        $this->reset(['suche', 'art', 'tage', 'sortierung']);
        $this->resetPage();
    }

    /**
     * Move a file to the trash. The file on disk stays - it goes when the
     * entry is deleted for good under Admin -> Papierkorb.
     *
     * The id is checked against the customer: otherwise another customer's
     * file could be deleted with a foreign id.
     */
    public function delete(int $id): void
    {
        Gate::authorize('delete', File::class);

        $datei = File::where('customer_id', $this->customerId)->find($id);

        // abort instead of findOrFail: that yields a clean 404 instead of an
        // exception passed through.
        abort_unless($datei !== null, 404);

        CustomerAccess::assertWritable((int) $datei->customer_id);
        $datei->delete();
        $this->auswahlDateien = array_values(array_diff($this->auswahlDateien, [(string) $id]));

        $this->dispatch('notice', text: __('Datei in den Papierkorb verschoben.'));
    }

    public function render()
    {
        // The folder in the address may be gone (deleted in another tab) or
        // belong to someone else: then the top level instead of an error.
        $aktuell = $this->ordner !== null
            ? FileFolder::where('customer_id', $this->customerId)->find($this->ordner)
            : null;
        if ($this->ordner !== null && ! $aktuell) {
            $this->ordner = null;
        }

        $gefiltert = $this->gefiltert();
        $files = $this->query()->with($gefiltert ? 'folder' : [])->paginate(Setting::listPageSize());

        return view('livewire.file-list', [
            'customer' => Customer::findOrFail($this->customerId),
            'files' => $files,
            // Folders above the files, on the first page only - they are not
            // part of the paging.
            'ordnerListe' => ! $gefiltert && $files->onFirstPage() ? $this->subfolders()->withCount(['files', 'children'])->get() : collect(),
            'pfad' => $aktuell?->path() ?? collect(),
            'gesamt' => File::where('customer_id', $this->customerId)->count(),
            'arten' => collect(config('custom.file_arten'))->map(fn ($a) => $a[0])->all(),
            'gefiltert' => $gefiltert,
            'ziele' => $this->auswahlDateien || $this->auswahlOrdner ? FileFolder::choicesFor($this->customerId) : [],
            'pfadNamen' => $gefiltert ? FileFolder::choicesFor($this->customerId) : [],
        ]);
    }

    private function gefiltert(): bool
    {
        return $this->suche !== '' || $this->art !== '' || $this->tage > 0;
    }

    /**
     * The files of the list. Without a filter those of the open folder; a
     * filter searches every folder - "where was that contract?" does not
     * know the folder either.
     */
    private function query()
    {
        $abfrage = File::where('customer_id', $this->customerId)
            ->when(! $this->gefiltert(), fn ($a) => $a->where('file_folder_id', $this->ordner))
            ->when($this->suche !== '', fn ($a) => $a->whereContains(['name', 'extension'], $this->suche))
            ->when($this->tage > 0, fn ($a) => $a->where('created_at', '>=', $this->grenze()))
            ->when($this->art !== '', fn ($a) => $this->limitToType($a));

        return match ($this->sortierung) {
            'aelteste' => $abfrage->oldest(),
            'name' => $abfrage->orderBy('name'),
            // Without a stored size (a legacy file) to the back instead of the
            // front: an empty figure is not a small file.
            'groesse' => $abfrage->orderByRaw('size IS NULL')->orderByDesc('size'),
            default => $abfrage->latest(),
        };
    }

    private function subfolders()
    {
        return FileFolder::where('customer_id', $this->customerId)
            ->where('parent_id', $this->ordner)
            ->orderBy('name');
    }

    /** A folder of this customer, else 404 - never one by a foreign id. */
    private function folder(int $id): FileFolder
    {
        $ordner = FileFolder::where('customer_id', $this->customerId)->find($id);
        abort_unless($ordner !== null, 404);

        return $ordner;
    }

    /**
     * A folder name, trimmed and checked: not empty, not too long, and not
     * twice in the same place - two "VPN" side by side cannot be told apart.
     */
    private function checkedName(string $roh, string $feld, ?int $elternId, ?int $ausser = null): string
    {
        $name = trim($roh);

        if ($name === '') {
            throw ValidationException::withMessages([$feld => __('Bitte einen Namen eingeben.')]);
        }
        if (mb_strlen($name) > 100) {
            throw ValidationException::withMessages([$feld => __('Höchstens 100 Zeichen.')]);
        }
        if ($this->nameTaken($name, $elternId, $ausser)) {
            throw ValidationException::withMessages([$feld => __('Einen Ordner mit diesem Namen gibt es hier schon.')]);
        }

        return $name;
    }

    private function nameTaken(string $name, ?int $elternId, ?int $ausser = null): bool
    {
        return FileFolder::where('customer_id', $this->customerId)
            ->where('parent_id', $elternId)
            ->when($ausser, fn ($a) => $a->where('id', '!=', $ausser))
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->exists();
    }

    /** Levels a folder brings along: 1 for itself, plus its deepest subfolder. */
    private function subtreeHeight(FileFolder $ordner): int
    {
        $kinder = FileFolder::where('customer_id', $this->customerId)->pluck('parent_id', 'id');

        $hoehe = function (int $id, int $tiefe) use (&$hoehe, $kinder): int {
            $max = $tiefe;
            foreach ($kinder as $kind => $eltern) {
                if ($eltern !== null && (int) $eltern === $id && $tiefe < FileFolder::MAX_DEPTH + 1) {
                    $max = max($max, $hoehe($kind, $tiefe + 1));
                }
            }

            return $max;
        };

        return $hoehe($ordner->id, 1);
    }

    /**
     * Limit to one kind.
     *
     * "datei" is the remainder - everything in no extension list. That cannot
     * be expressed as a list, only as its opposite.
     */
    private function limitToType($abfrage)
    {
        // Compared in lower case: the extension is stored as it was uploaded -
        // "Vertrag.PDF" is a PDF file and should not be missing from the
        // filter. On SQLite (tests) IN otherwise compares letter for letter.
        // buchstabengetreu.
        $spalte = DB::raw('LOWER(extension)');

        if ($this->art === 'datei') {
            return $abfrage->whereNotIn($spalte, File::bekannteEndungen());
        }

        return $abfrage->whereIn($spalte, File::extensionsForType($this->art));
    }

    /**
     * From when files are shown.
     *
     * "today" means today, not "the last 24 hours" - the same rule as in the
     * log.
     */
    private function grenze(): Carbon
    {
        return $this->tage === 1 ? now()->startOfDay() : now()->subDays($this->tage);
    }
}

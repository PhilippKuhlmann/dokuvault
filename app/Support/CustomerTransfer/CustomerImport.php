<?php

namespace App\Support\CustomerTransfer;

use App\Models\Customer;
use App\Support\CustomerPurge;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;
use ZipArchive;

/**
 * A customer export back in, as a new customer (ADR-0012).
 *
 * Every row gets a new id, and every column pointing to another row is
 * rewritten to that row's new id. Shared rows (operating systems, mail
 * providers ...) are looked up by name; users by username, and where there
 * is none the column stays empty. Secrets are encrypted with this instance's
 * key, files land under the new customer's slug.
 *
 * The rows go in through the query builder, not the models: no model event
 * is meant to run - a certificate would re-read its expiry date, a VM drop its
 * site, every row write an entry to the log.
 *
 * All in one transaction: an import either arrives whole or not at all.
 */
final class CustomerImport
{
    /** @var array<string, array<int, int|null>> table => old id => new id */
    private array $ids = [];

    /** @var list<string> files written, removed again if the import fails */
    private array $written = [];

    /** @var list<string> what the admin should know afterwards */
    private array $notes = [];

    /** @var array<string, array<string, bool>> table => column => nullable */
    private array $columns = [];

    private Customer $customer;

    /** Dateien.zip, taken out of the archive once it is needed (format 2). */
    private ?ZipArchive $inner = null;

    private ?string $innerPath = null;

    public function __construct(private readonly TransferMap $map = new TransferMap) {}

    /** @return list<string> */
    public function notes(): array
    {
        return $this->notes;
    }

    public function run(string $archive, string $password, ?string $name = null): Customer
    {
        $zip = new ZipArchive;
        if ($zip->open($archive, ZipArchive::RDONLY) !== true) {
            throw new TransferFailed(__('Die Datei ist kein DokuVault-Export.'));
        }
        $zip->setPassword($password);

        try {
            $manifest = $this->checkedManifest($zip);
            $globals = $this->read($zip, 'globals.json') ?? [];

            return DB::transaction(function () use ($zip, $manifest, $globals, $name) {
                $this->customer = $this->createCustomer($manifest['customer'], $name);
                $this->resolveGlobals($globals);
                $this->fillInLater($this->insertTables($zip));
                $this->remapJson();

                return $this->customer;
            });
        } catch (Throwable $e) {
            foreach ($this->written as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        } finally {
            $zip->close();
            $this->inner?->close();
            if ($this->innerPath) {
                @unlink($this->innerPath);
            }
        }
    }

    private function checkedManifest(ZipArchive $zip): array
    {
        $manifest = $this->read($zip, 'manifest.json');

        if (! is_array($manifest) || ! isset($manifest['format'], $manifest['customer']['name'])) {
            throw new TransferFailed(__('Die Datei ist kein DokuVault-Export.'));
        }

        if ($manifest['format'] > TransferMap::FORMAT
            || (! empty($manifest['schema']) && ! DB::table('migrations')->where('migration', $manifest['schema'])->exists())) {
            throw new TransferFailed(__('Der Export stammt aus einer neueren DokuVault-Version. Bitte zuerst diese Installation aktualisieren.'));
        }

        return $manifest;
    }

    /** An entry as JSON, null if it is not there. Wrong password: an error. */
    private function read(ZipArchive $zip, string $name): mixed
    {
        if ($zip->locateName($name) === false) {
            return null;
        }

        $content = $zip->getFromName($name);
        if ($content === false) {
            throw new TransferFailed(__('Das Kennwort stimmt nicht.'));
        }

        try {
            return json_decode($content, true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new TransferFailed(__('Die Datei ist kein DokuVault-Export.'));
        }
    }

    private function createCustomer(array $exported, ?string $name): Customer
    {
        $number = $exported['customer_number'] ?? null;
        if ($number !== null && Customer::withoutGlobalScopes()->where('customer_number', $number)->exists()) {
            $this->notes[] = __('Die Kundennummer :nummer ist hier schon vergeben und bleibt leer.', ['nummer' => $number]);
            $number = null;
        }

        return Customer::create([
            'name' => filled($name) ? $name : $exported['name'],
            'customer_number' => $number,
        ]);
    }

    /** The shared rows: found by their key, made where that is allowed. */
    private function resolveGlobals(array $globals): void
    {
        foreach (TransferMap::GLOBALS as $table => $rule) {
            foreach ($globals[$table] ?? [] as $oldId => $row) {
                $key = [];
                foreach ($rule['key'] as $column) {
                    $key[$column] = $column === 'checklist_template_id'
                        ? ($this->ids['checklist_templates'][(int) ($row[$column] ?? 0)] ?? null)
                        : ($row[$column] ?? null);
                }

                $id = null;
                if (! in_array(null, $key, true)) {
                    $query = DB::table($table)->where($key);
                    if ($table === 'checklist_template_items') {
                        $query->whereNull('customer_id');
                    }
                    if ($this->has($table, 'deleted_at')) {
                        $query->orderByRaw('deleted_at is null desc');
                    }
                    $id = $query->value('id');
                }

                if (! $id && $rule['create']) {
                    $id = DB::table($table)->insertGetId($this->fit($table, array_merge($row, ['created_at' => now(), 'updated_at' => now()])));
                    $this->notes[] = __('Neu angelegt: :was „:name“.', [
                        'was' => $this->label($table),
                        'name' => $row[$rule['key'][0]] ?? '',
                    ]);
                }

                $this->ids[$table][(int) $oldId] = $id ?: null;
            }
        }
    }

    private function label(string $table): string
    {
        return match ($table) {
            'checklist_templates' => __('Checklisten-Vorlage'),
            'mailbox_providers' => __('Mail-Anbieter'),
            'managed_services' => __('Leistung'),
            'operating_systems' => __('Betriebssystem'),
            'rack_catalog_items' => __('Rack-Katalogeintrag'),
            default => $table,
        };
    }

    /**
     * @return list<array{0: string, 1: int, 2: array<string, int>}> rows with
     *                                                               columns that wait until all rows are in
     */
    private function insertTables(ZipArchive $zip): array
    {
        $later = [];
        $dropped = 0;

        foreach ($this->map->tables() as $table) {
            foreach ($this->read($zip, "tables/{$table}.json") ?? [] as $row) {
                $oldId = $row['id'] ?? null;
                unset($row['id']);

                if (array_key_exists('customer_id', $row)) {
                    $row['customer_id'] = $this->customer->id;
                }

                $wait = [];
                foreach ($this->map->references($table) as $column => $target) {
                    if (! isset($row[$column])) {
                        continue;
                    }
                    if ($this->map->isDeferred($table, $column)) {
                        $wait[$column] = (int) $row[$column];
                        $row[$column] = null;

                        continue;
                    }

                    $row[$column] = $this->ids[$target][(int) $row[$column]] ?? null;
                    if ($row[$column] === null && ! $this->nullable($table, $column)) {
                        $dropped++;

                        continue 2;
                    }
                }

                if ($morph = TransferMap::MORPHS[$table] ?? null) {
                    [$typeColumn, $idColumn] = $morph;
                    if (isset($row[$typeColumn], $row[$idColumn])) {
                        $target = $this->map->tableOfClass($row[$typeColumn]);
                        $row[$idColumn] = $target ? ($this->ids[$target][(int) $row[$idColumn]] ?? null) : null;
                        if ($row[$idColumn] === null) {
                            $dropped++;

                            continue;
                        }
                    }
                }

                foreach ($row as $column => $value) {
                    if (is_array($value)) {
                        $row[$column] = $this->unpack($zip, $value);
                    }
                }

                $row = $this->fit($table, $row);
                if ($this->has($table, 'id')) {
                    $newId = DB::table($table)->insertGetId($row);
                    $this->ids[$table][(int) $oldId] = $newId;
                    if ($wait) {
                        $later[] = [$table, $newId, $wait];
                    }
                } else {
                    DB::table($table)->insert($row);
                }
            }
        }

        if ($dropped) {
            $this->notes[] = trans_choice('{1} Ein Eintrag verwies auf etwas, das nicht mitkam, und wurde ausgelassen.|[2,*] :count Einträge verwiesen auf etwas, das nicht mitkam, und wurden ausgelassen.', $dropped);
        }

        return $later;
    }

    /** A folder's parent and the like - now that every row has its new id. */
    private function fillInLater(array $later): void
    {
        foreach ($later as [$table, $id, $columns]) {
            $set = [];
            foreach ($columns as $column => $old) {
                $set[$column] = $this->ids[$this->map->references($table)[$column]][$old] ?? null;
            }
            DB::table($table)->where('id', $id)->update($set);
        }
    }

    /** Ids inside JSON columns (TransferMap::JSON_IDS). */
    private function remapJson(): void
    {
        foreach (TransferMap::JSON_IDS as $where => $keys) {
            [$table, $column] = explode('.', $where);
            $new = array_values(array_filter($this->ids[$table] ?? []));
            $rows = $new ? DB::table($table)->whereIn('id', $new)->whereNotNull($column)->get(['id', $column]) : collect();

            foreach ($rows as $row) {
                $data = json_decode($row->{$column}, true);
                if (! is_array($data)) {
                    continue;
                }

                foreach ($keys as $key => [$how, $target]) {
                    if (! is_array($data[$key] ?? null)) {
                        continue;
                    }
                    $map = $this->ids[$target] ?? [];
                    $data[$key] = $how === 'keys'
                        ? collect($data[$key])->mapWithKeys(fn ($v, $k) => isset($map[(int) $k]) ? [$map[(int) $k] => $v] : [])->all()
                        : collect($data[$key])->map(fn ($v) => $map[(int) $v] ?? null)->filter()->values()->all();
                }

                DB::table($table)->where('id', $row->id)->update([$column => json_encode($data)]);
            }
        }
    }

    /** A secret encrypted again, a file written - the value for the column. */
    private function unpack(ZipArchive $zip, array $value): ?string
    {
        if (array_key_exists('$secret', $value)) {
            return $value['$secret'] === null ? null : Crypt::encryptString((string) $value['$secret']);
        }

        if (isset($value['$file'], $value['path'])) {
            $source = isset($value['zip']) ? $this->inner($zip, (string) $value['zip']) : $zip;

            return $this->writeFile($source, (string) $value['$file'], (string) $value['path']);
        }

        throw new TransferFailed(__('Die Datei ist kein DokuVault-Export.'));
    }

    /**
     * The archive of files inside the archive. Written to a temporary file
     * rather than held in memory - it is as large as the customer's files.
     */
    private function inner(ZipArchive $zip, string $name): ZipArchive
    {
        if ($name !== CustomerExport::FILES_ZIP) {
            throw new TransferFailed(__('Die Datei ist kein DokuVault-Export.'));
        }

        if (! $this->inner) {
            $stream = $zip->getStream($name);
            if ($stream === false) {
                throw new TransferFailed(__('Das Kennwort stimmt nicht.'));
            }
            $this->innerPath = tempnam(sys_get_temp_dir(), 'dokuvault-import-');
            $out = fopen($this->innerPath, 'wb');
            stream_copy_to_stream($stream, $out);
            fclose($out);
            fclose($stream);

            $this->inner = new ZipArchive;
            if ($this->inner->open($this->innerPath, ZipArchive::RDONLY) !== true) {
                $this->inner = null;
                throw new TransferFailed(__('Das Kennwort stimmt nicht.'));
            }
        }

        return $this->inner;
    }

    private function writeFile(ZipArchive $zip, string $entry, string $path): string
    {
        // The path comes out of the archive: only into one of the customer's
        // own folders, never up and out of it.
        $segments = explode('/', str_replace('\\', '/', $path));
        if (count($segments) < 2 || ! in_array($segments[0], CustomerPurge::FOLDERS, true)
            || array_intersect($segments, ['', '.', '..'])) {
            throw new TransferFailed(__('Die Datei ist kein DokuVault-Export.'));
        }

        $disk = Storage::disk('local');
        $target = $this->customer->slug.'/'.implode('/', $segments);
        $base = pathinfo($target, PATHINFO_DIRNAME).'/'.pathinfo($target, PATHINFO_FILENAME);
        $extension = pathinfo($target, PATHINFO_EXTENSION);
        for ($n = 1; $disk->exists($target); $n++) {
            $target = $base.'-'.$n.($extension !== '' ? '.'.$extension : '');
        }

        $content = $zip->getFromName($entry);
        if ($content === false) {
            throw new TransferFailed(__('Das Kennwort stimmt nicht.'));
        }
        $disk->put($target, $content);
        $this->written[] = $target;

        return $target;
    }

    /** Only the columns this installation has; a column it lacks is dropped. */
    private function fit(string $table, array $row): array
    {
        return array_intersect_key($row, $this->columnsOf($table));
    }

    private function has(string $table, string $column): bool
    {
        return isset($this->columnsOf($table)[$column]);
    }

    private function nullable(string $table, string $column): bool
    {
        return $this->columnsOf($table)[$column] ?? true;
    }

    /** @return array<string, bool> column => nullable */
    private function columnsOf(string $table): array
    {
        return $this->columns[$table] ??= collect(Schema::getColumns($table))
            ->mapWithKeys(fn ($column) => [$column['name'] => (bool) $column['nullable']])->all();
    }
}

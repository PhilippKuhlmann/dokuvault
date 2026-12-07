<?php

namespace App\Support\CustomerTransfer;

use App\Models\Customer;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * One customer into one ZIP, every entry AES-256 encrypted with a password
 * the admin chooses (ADR-0012).
 *
 * Inside, the secrets stand in plain text: the APP_KEY they are encrypted
 * with here is this instance's, and another instance could not read them.
 * The password of the archive takes over their protection.
 *
 * The customer's files go along under numbered names - the names of the
 * entries are not encrypted in a ZIP, and "VPN-OTP-Mueller.png" says enough.
 */
final class CustomerExport
{
    /** The base64 start of {"iv": - what every Crypt::encryptString value begins with. */
    private const ENCRYPTED_PREFIX = 'eyJpdiI6';

    private int $fileCount = 0;

    public function __construct(private readonly TransferMap $map = new TransferMap) {}

    /**
     * Writes the archive to $target.
     *
     * @return array<string, int> rows per table
     */
    public function run(Customer $customer, string $password, string $target): array
    {
        $zip = new ZipArchive;
        if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Cannot write '.$target);
        }

        $ids = [];
        $counts = [];
        $pointedTo = [];

        foreach ($this->map->tables() as $table) {
            $rows = $this->rowsOf($table, $customer->id, $ids)
                ->map(fn ($row) => $this->prepare((array) $row, $customer->slug, $zip, $password))
                ->all();

            $ids[$table] = array_column($rows, 'id');
            $counts[$table] = count($rows);

            foreach ($this->map->references($table) as $column => $target) {
                foreach ($rows as $row) {
                    if (is_int($row[$column] ?? null)) {
                        $pointedTo[$target][] = $row[$column];
                    }
                }
            }

            $this->add($zip, "tables/{$table}.json", $this->json($rows), $password);
        }

        $this->add($zip, 'globals.json', $this->json($this->globals($pointedTo, $ids)), $password);
        $this->add($zip, 'manifest.json', $this->json([
            'format' => TransferMap::FORMAT,
            'schema' => DB::table('migrations')->orderByDesc('id')->value('migration'),
            'exported_at' => now()->toIso8601String(),
            'customer' => ['name' => $customer->name, 'customer_number' => $customer->customer_number],
            'tables' => $counts,
            'files' => $this->fileCount,
        ]), $password);

        if (! $zip->close()) {
            throw new RuntimeException('Cannot write '.$target);
        }

        return $counts;
    }

    /** The rows of a table that belong to the customer - those in the trash included. */
    private function rowsOf(string $table, int $customerId, array $ids): Collection
    {
        if (isset(TransferMap::CHILDREN[$table])) {
            $column = TransferMap::CHILDREN[$table];
            $parent = $this->map->references($table)[$column];

            return collect($ids[$parent] ?? [])->chunk(500)
                ->flatMap(fn ($chunk) => DB::table($table)->whereIn($column, $chunk->all())->orderBy('id')->get());
        }

        return DB::table($table)->where('customer_id', $customerId)->orderBy('id')->get();
    }

    /** Secrets in plain text, files into the archive. */
    private function prepare(array $row, string $slug, ZipArchive $zip, string $password): array
    {
        foreach ($row as $column => $value) {
            if (! is_string($value) || $value === '') {
                continue;
            }

            if (str_starts_with($value, self::ENCRYPTED_PREFIX)) {
                try {
                    $row[$column] = ['$secret' => Crypt::decryptString($value)];

                    continue;
                } catch (DecryptException) {
                    // Looked like one, wasn't: stays as it is.
                }
            }

            if (str_starts_with($value, $slug.'/') && Storage::disk('local')->exists($value)) {
                $entry = 'files/'.(++$this->fileCount);
                $zip->addFile(Storage::disk('local')->path($value), $entry);
                $zip->setEncryptionName($entry, ZipArchive::EM_AES_256, $password);
                $row[$column] = ['$file' => $entry, 'path' => substr($value, strlen($slug) + 1)];
            }
        }

        return $row;
    }

    /**
     * Copies of the shared rows the customer points to, by their old id -
     * for the other side to find again by their key.
     *
     * @param  array<string, list<int>>  $pointedTo  table => ids pointed to
     * @param  array<string, list<int>>  $exported  table => ids that travel anyway
     */
    private function globals(array $pointedTo, array $exported): array
    {
        $globals = [];

        foreach (array_keys(TransferMap::GLOBALS) as $table) {
            $wanted = array_values(array_diff(array_unique($pointedTo[$table] ?? []), $exported[$table] ?? []));
            if (! $wanted) {
                continue;
            }

            $columns = $table === 'users' ? ['id', 'username'] : ['*'];
            $globals[$table] = DB::table($table)->whereIn('id', $wanted)->get($columns)
                ->mapWithKeys(fn ($row) => [$row->id => collect((array) $row)->except(TransferMap::GLOBAL_DROP)->all()])
                ->all();
        }

        // A standard step is found by its template - that template has to
        // travel as well. (The template comes first in GLOBALS, so its ids
        // are added here, after the steps are known.)
        $templates = collect($globals['checklist_template_items'] ?? [])->pluck('checklist_template_id')
            ->merge(array_keys($globals['checklist_templates'] ?? []))->unique()->all();
        if ($templates) {
            $globals['checklist_templates'] = DB::table('checklist_templates')->whereIn('id', $templates)->get()
                ->mapWithKeys(fn ($row) => [$row->id => collect((array) $row)->except(TransferMap::GLOBAL_DROP)->all()])
                ->all();
        }

        return $globals;
    }

    private function json(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    private function add(ZipArchive $zip, string $name, string $content, string $password): void
    {
        $zip->addFromString($name, $content);
        $zip->setEncryptionName($name, ZipArchive::EM_AES_256, $password);
    }
}

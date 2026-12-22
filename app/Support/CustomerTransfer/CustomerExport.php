<?php

namespace App\Support\CustomerTransfer;

use App\Models\Customer;
use App\Support\StoragePath;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * One customer into one ZIP, every entry AES-256 encrypted with a password
 * the admin chooses (ADR-0012, ADR-0013).
 *
 * Inside, the secrets stand in plain text: the APP_KEY they are encrypted
 * with here is this instance's, and another instance could not read them.
 * The password of the archive takes over their protection.
 *
 * Two readers: DokuVault reads tables/ and globals.json; a person reads
 * Dokumentation.pdf and Dateien.zip, which holds the customer's files under
 * their names and folders. The names sit inside an encrypted entry on
 * purpose - the names of the entries themselves are not encrypted in a ZIP,
 * and "VPN-OTP-Mueller.png" says enough. Only LIESMICH.txt stands open: how
 * to open the rest, nothing about the customer.
 */
final class CustomerExport
{
    /** The base64 start of {"iv": - what every Crypt::encryptString value begins with. */
    private const ENCRYPTED_PREFIX = 'eyJpdiI6';

    /**
     * The columns that hold a stored file. Only these: any other text may
     * look like a path and must not pull a file into the archive.
     */
    private const FILE_COLUMNS = [
        'files' => 'file_path',
        'license_accesses' => 'file_path',
        'license_software' => 'file_path',
        'license_windows' => 'file_path',
    ];

    public const FILES_ZIP = 'Dateien.zip';

    public const PDF = 'Dokumentation.pdf';

    public const README = 'LIESMICH.txt';

    private int $fileCount = 0;

    private ?ZipArchive $files = null;

    private ?string $filesPath = null;

    /** @var array<string, true> names already used in Dateien.zip */
    private array $used = [];

    /** @var array<int, array{name: string, parent: int|null}>|null */
    private ?array $folders = null;

    private int $customerId = 0;

    public function __construct(private readonly TransferMap $map = new TransferMap) {}

    /**
     * Writes the archive to $target.
     *
     * @param  string|null  $pdf  the customer documentation (CustomerPdf) to lay in
     * @return array<string, int> rows per table
     */
    public function run(Customer $customer, #[\SensitiveParameter] string $password, string $target, ?string $pdf = null): array
    {
        $zip = new ZipArchive;
        if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Cannot write '.$target);
        }

        $this->customerId = $customer->id;
        $ids = [];
        $counts = [];
        $pointedTo = [];

        try {
            foreach ($this->map->tables() as $table) {
                $rows = $this->rowsOf($table, $customer->id, $ids)
                    ->map(fn ($row) => $this->prepare($table, (array) $row, $customer))
                    ->all();

                $ids[$table] = array_column($rows, 'id');
                $counts[$table] = count($rows);

                foreach ($this->map->references($table) as $column => $referenced) {
                    foreach ($rows as $row) {
                        if (is_int($row[$column] ?? null)) {
                            $pointedTo[$referenced][] = $row[$column];
                        }
                    }
                }

                $this->add($zip, "tables/{$table}.json", $this->json($rows), $password);
            }

            if ($this->files) {
                $this->files->close();
                $zip->addFile($this->filesPath, self::FILES_ZIP);
                $zip->setEncryptionName(self::FILES_ZIP, ZipArchive::EM_AES_256, $password);
            }

            if ($pdf !== null) {
                $this->add($zip, self::PDF, $pdf, $password);
            }

            $this->add($zip, 'globals.json', $this->json($this->globals($pointedTo, $ids)), $password);
            $this->add($zip, 'manifest.json', $this->json([
                'format' => TransferMap::FORMAT,
                'schema' => DB::table('migrations')->orderByDesc('id')->value('migration'),
                'exported_at' => now()->toIso8601String(),
                'customer' => ['name' => $customer->name, 'customer_number' => $customer->customer_number],
                'tables' => $counts,
                'files' => $this->fileCount,
                'pdf' => $pdf !== null,
            ]), $password);

            // Open on purpose: whoever gets the file needs to know how to open it.
            $zip->addFromString(self::README, self::readme());

            if (! $zip->close()) {
                throw new RuntimeException('Cannot write '.$target);
            }
        } finally {
            if ($this->filesPath) {
                @unlink($this->filesPath);
            }
        }

        return $counts;
    }

    /** What stands open in the archive - the same for every customer. */
    public static function readme(): string
    {
        return implode("\r\n", [
            'DokuVault - Kundenexport',
            '========================',
            '',
            'Diese ZIP-Datei ist mit einem Kennwort verschluesselt (AES-256).',
            'Das Kennwort erhalten Sie getrennt von dieser Datei.',
            '',
            'Oeffnen: Windows und macOS oeffnen AES-verschluesselte ZIP-Dateien nicht',
            'mit Bordmitteln. Geeignet sind z. B. 7-Zip (Windows), Keka oder',
            'The Unarchiver (macOS).',
            '',
            'Inhalt:',
            '  '.self::PDF.'   die vollstaendige Dokumentation zum Lesen und Drucken',
            '  '.self::FILES_ZIP.'         die hinterlegten Dateien mit ihren Ordnern',
            '  tables/, globals.json, manifest.json',
            '                      dieselben Daten maschinenlesbar - zum Einspielen in',
            '                      DokuVault (Admin > Kunden > Importieren)',
            '',
            'Achtung: Die Datei enthaelt alle Zugangsdaten im Klartext.',
            'Bitte sicher aufbewahren und das Kennwort getrennt davon.',
            '',
        ]);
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

    /** Secrets in plain text, files into Dateien.zip. */
    private function prepare(string $table, array $row, Customer $customer): array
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

            if ($column === (self::FILE_COLUMNS[$table] ?? null)
                && StoragePath::belongsTo($value, $customer) && Storage::disk('local')->exists($value)) {
                $entry = $this->readableName($table, $row, $value);
                $this->filesZip()->addFile(Storage::disk('local')->path($value), $entry);
                $this->fileCount++;
                $row[$column] = ['$file' => $entry, 'zip' => self::FILES_ZIP, 'path' => substr($value, strlen($customer->slug) + 1)];
            }
        }

        return $row;
    }

    private function filesZip(): ZipArchive
    {
        if (! $this->files) {
            $this->filesPath = tempnam(sys_get_temp_dir(), 'dokuvault-files-');
            $this->files = new ZipArchive;
            if ($this->files->open($this->filesPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Cannot write '.$this->filesPath);
            }
        }

        return $this->files;
    }

    /**
     * Where a file stands in Dateien.zip: a file under its name in its folders
     * (Dateien/VPN/OTP-Codes/otp-mueller.png), a licence document under
     * Lizenzen/. Never twice the same name.
     */
    private function readableName(string $table, array $row, string $stored): string
    {
        $folder = match ($table) {
            'files' => 'Dateien'.$this->folderPath($row['file_folder_id'] ?? null),
            'license_accesses' => 'Lizenzen/Zugaenge',
            'license_software' => 'Lizenzen/Software',
            'license_windows' => 'Lizenzen/Windows',
            default => 'Weitere/'.$table,
        };

        $name = $table === 'files' && filled($row['name'] ?? null)
            ? $row['name'].(filled($row['extension'] ?? null) ? '.'.$row['extension'] : '')
            : basename($stored);
        $name = $this->clean($name);

        $base = pathinfo($name, PATHINFO_FILENAME);
        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $entry = $folder.'/'.$name;
        for ($n = 2; isset($this->used[$entry]); $n++) {
            $entry = $folder.'/'.$base.' ('.$n.')'.($extension !== '' ? '.'.$extension : '');
        }
        $this->used[$entry] = true;

        return $entry;
    }

    /** "/VPN/OTP-Codes" for a file in OTP-Codes, "" at the top. */
    private function folderPath(?int $id): string
    {
        $this->folders ??= DB::table('file_folders')->where('customer_id', $this->customerId)->get(['id', 'name', 'parent_id'])
            ->mapWithKeys(fn ($folder) => [$folder->id => ['name' => $folder->name, 'parent' => $folder->parent_id]])->all();

        $path = '';
        // At most as deep as there are folders - a loop in the data ends here.
        for ($i = 0; $id && isset($this->folders[$id]) && $i <= count($this->folders); $i++) {
            $path = '/'.$this->clean($this->folders[$id]['name']).$path;
            $id = $this->folders[$id]['parent'];
        }

        return $path;
    }

    /** A name that is a name in every file system - no slashes, no colons. */
    private function clean(string $name): string
    {
        $name = trim(preg_replace('/[\x00-\x1F\/\\\\:*?"<>|]+/u', '_', $name) ?? '', ' .');

        return $name !== '' ? $name : 'Datei';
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

<?php

namespace App\Support\CustomerTransfer;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * What a customer export carries and how its rows hang together - the one
 * place export and import read it from (ADR-0012).
 *
 * The tables are not listed by hand: every table with a customer_id goes
 * along, unless SKIPPED names it with a reason. A new table therefore travels
 * without anyone thinking of it, and a test fails if it can't (an id column
 * that points somewhere the map does not know).
 *
 * The references come from the foreign keys of the database the code runs
 * on, plus the few id columns that have none (LOOSE) and the polymorphic
 * pairs (MORPHS).
 */
final class TransferMap
{
    /**
     * Bumped when the layout of the archive changes, not with the schema.
     * 2: files in Dateien.zip under their names, PDF and readme (ADR-0013).
     */
    public const FORMAT = 2;

    /**
     * Tables with a customer_id that stay behind.
     *
     * @var array<string, string> table => why
     */
    public const SKIPPED = [
        'activity_log' => 'the history of this instance, written by its users',
        'agent_installations' => 'bound to this instance: an agent reports to one server',
        'agent_tokens' => 'bound to this instance: an agent reports to one server',
        'customer_team' => 'teams belong to the instance, not to the customer',
        'documentation_runs' => 'progress of a user of this instance in the wizard',
        'network_scan_findings' => 'scan results of the agents - the next scan brings them back',
        'pdf_exports' => 'generated files, made again at any time',
        'statistik_werte' => 'counters of this instance',
        'users' => 'logins of this instance: passwords and second factors stay here',
    ];

    /**
     * Tables without a customer_id that hang off an exported table.
     *
     * @var array<string, string> table => column pointing to the parent
     */
    public const CHILDREN = [
        'ad_domain_hosts' => 'ad_domain_id',
        'ad_group_ad_user' => 'ad_group_id',
        'backup_runs' => 'backup_id',
        'checklist_items' => 'checklist_id',
        'rack_items' => 'rack_id',
        'scan_target_scanner' => 'scan_target_id',
    ];

    /**
     * Id columns without a foreign key.
     *
     * @var array<string, string> table.column => referenced table
     */
    public const LOOSE = [
        'computers.operating_system_id' => 'operating_systems',
        'mailboxes.mailbox_provider_id' => 'mailbox_providers',
        'rack_items.rack_catalog_item_id' => 'rack_catalog_items',
    ];

    /**
     * Polymorphic references: the type column holds a model class.
     *
     * @var array<string, array{0: string, 1: string}> table => [type column, id column]
     */
    public const MORPHS = [
        'ad_domain_hosts' => ['host_type', 'host_id'],
        'credential_links' => ['credentialable_type', 'credentialable_id'],
        'ip_addresses' => ['ipable_type', 'ipable_id'],
        'network_shares' => ['host_type', 'host_id'],
        'password_histories' => ['subject_type', 'subject_id'],
        'rack_items' => ['device_type', 'device_id'],
    ];

    /**
     * Rows every customer shares. They travel as a copy and are found again
     * on the other side by their natural key - or made, where 'create' says
     * so. A user is never made: a missing one leaves the column empty.
     *
     * In this order: a template step's key needs its template first.
     *
     * @var array<string, array{key: list<string>, create: bool}>
     */
    public const GLOBALS = [
        'checklist_templates' => ['key' => ['type'], 'create' => true],
        'checklist_template_items' => ['key' => ['checklist_template_id', 'section', 'title'], 'create' => false],
        'mailbox_providers' => ['key' => ['name'], 'create' => true],
        'managed_services' => ['key' => ['name'], 'create' => true],
        'operating_systems' => ['key' => ['name'], 'create' => true],
        'rack_catalog_items' => ['key' => ['name'], 'create' => true],
        'users' => ['key' => ['username'], 'create' => false],
    ];

    /**
     * Ids inside JSON columns. 'keys': the ids are the keys of the object
     * (share id => access level), 'values': a list of ids.
     *
     * @var array<string, array<string, array{0: 'keys'|'values', 1: string}>>
     */
    public const JSON_IDS = [
        'checklists.request' => [
            'drives' => ['keys', 'network_shares'],
            'options' => ['values', 'checklist_options'],
        ],
    ];

    /** Columns of a global row that are never copied. */
    public const GLOBAL_DROP = ['id', 'created_at', 'updated_at', 'deleted_at', 'image_path'];

    /** @var array<string, array<string, string>> */
    private array $references = [];

    /** @var list<string>|null */
    private ?array $tables = null;

    /**
     * The exported tables, parents before the tables that point to them.
     *
     * @return list<string>
     */
    public function tables(): array
    {
        if ($this->tables !== null) {
            return $this->tables;
        }

        $owned = collect(Schema::getTableListing(schemaQualified: false))
            ->reject(fn ($table) => $table === 'customers' || isset(self::SKIPPED[$table]))
            ->filter(fn ($table) => Schema::hasColumn($table, 'customer_id'))
            ->merge(array_keys(self::CHILDREN))
            ->unique()->sort()->values()->all();

        return $this->tables = $this->ordered($owned);
    }

    /**
     * Every id column of a table that points somewhere, customer_id aside.
     *
     * @return array<string, string> column => referenced table
     */
    public function references(string $table): array
    {
        if (! isset($this->references[$table])) {
            $found = [];
            foreach (Schema::getForeignKeys($table) as $key) {
                if (count($key['columns']) === 1 && $key['columns'][0] !== 'customer_id') {
                    $found[$key['columns'][0]] = $key['foreign_table'];
                }
            }
            foreach (self::LOOSE as $where => $target) {
                [$owner, $column] = explode('.', $where);
                if ($owner === $table) {
                    $found[$column] = $target;
                }
            }
            $this->references[$table] = $found;
        }

        return $this->references[$table];
    }

    /** The table behind a model class in a polymorphic column, or null. */
    public function tableOfClass(?string $class): ?string
    {
        if (! $class || ! class_exists($class) || ! is_subclass_of($class, Model::class)) {
            return null;
        }

        return (new $class)->getTable();
    }

    /**
     * Parents first. A table that points to itself (folders in folders) is
     * no cycle - its own column is filled in afterwards. Polymorphic tables
     * come last: they may point to any of the others.
     *
     * @param  list<string>  $tables
     * @return list<string>
     */
    private function ordered(array $tables): array
    {
        $set = array_flip($tables);
        $morph = array_values(array_filter($tables, fn ($t) => isset(self::MORPHS[$t])));
        $plain = array_values(array_diff($tables, $morph));

        $needs = [];
        foreach ($tables as $table) {
            $needs[$table] = array_values(array_unique(array_filter(
                $this->references($table),
                fn ($target) => $target !== $table && isset($set[$target]),
            )));
        }

        $order = [];
        // The plain ones wait for plain parents only; a plain table pointing
        // to a polymorphic one (a scan target to a share, say) gets that
        // column filled in afterwards, like a folder's parent.
        foreach ([$plain, $morph] as $round) {
            $pending = $round;
            while ($pending) {
                $ready = array_values(array_filter($pending, fn ($t) => ! array_diff(
                    array_filter($needs[$t], fn ($n) => $round === $morph || ! in_array($n, $morph, true)),
                    $order,
                )));
                if (! $ready) {
                    throw new RuntimeException('Circular references between: '.implode(', ', $pending));
                }
                array_push($order, ...$ready);
                $pending = array_values(array_diff($pending, $ready));
            }
        }

        return $order;
    }

    /**
     * Whether a column has to wait until all tables are in: it points to its
     * own table, or from a plain table to a polymorphic one.
     */
    public function isDeferred(string $table, string $column): bool
    {
        $target = $this->references($table)[$column] ?? null;

        return $target === $table || (! isset(self::MORPHS[$table]) && isset(self::MORPHS[$target]));
    }
}

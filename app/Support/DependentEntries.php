<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Entries the database would delete together with another one.
 *
 * Every device points at its site with "on delete cascade". Deleting a site
 * for good therefore took its servers, networks and computers along - live
 * ones, without trash and without a question. Whoever deletes for good asks
 * here first.
 *
 * Counted are only the kinds with a page and a trash of their own
 * (config custom.trashables). What is merely a part of the entry - the ports
 * of a patch panel, the runs of a backup - goes with it as it should.
 */
class DependentEntries
{
    /** @var array<string, list<array{0: string, 1: string}>> table => [table, column] pointing at it */
    private static array $references = [];

    /** How many entries hang on this one, those in the trash included. */
    public static function count(Model $object): int
    {
        return (int) collect(self::referencesTo($object->getTable()))
            ->sum(fn (array $reference) => DB::table($reference[0])->where($reference[1], $object->getKey())->count());
    }

    /** @return list<array{0: string, 1: string}> */
    private static function referencesTo(string $table): array
    {
        return self::$references[$table] ??= collect(config('custom.trashables'))
            ->map(fn (array $entry) => (new $entry[0])->getTable())
            ->unique()
            ->flatMap(fn (string $from) => collect(Schema::getForeignKeys($from))
                ->filter(fn (array $key) => $key['foreign_table'] === $table && $key['on_delete'] === 'cascade')
                ->map(fn (array $key) => [$from, $key['columns'][0]]))
            ->values()
            ->all();
    }
}

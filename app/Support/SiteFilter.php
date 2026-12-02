<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\Site;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * The site chosen in the sidebar (session "site") - one rule for every list,
 * plan and map.
 *
 * It only counts when it is a site of the customer being looked at: "all",
 * nothing chosen, or a site left in the session from another customer mean
 * no filter. The rule used to be written out five times (controller base,
 * object list, VLAN list, server map, network map), each copy a chance to
 * drift.
 */
final class SiteFilter
{
    /** Per table: whether it has a site_id column - saves a schema query per list. */
    private static array $hasSiteColumn = [];

    /** The chosen site of this customer, or null for all sites. */
    public static function siteId(Customer|int $customer): ?int
    {
        $site = session('site');

        if (! $site || $site === 'all') {
            return null;
        }

        return Site::forCustomer($customer)->whereKey($site)->exists() ? (int) $site : null;
    }

    /** Limits the query to the chosen site - only where the model has a site at all. */
    public static function apply(Builder $query, Customer|int $customer): Builder
    {
        $model = $query->getModel();

        if (! self::hasSiteColumn($model)) {
            return $query;
        }

        $siteId = self::siteId($customer);

        return $siteId ? $query->where($model->qualifyColumn('site_id'), $siteId) : $query;
    }

    private static function hasSiteColumn(Model $model): bool
    {
        $table = $model->getTable();

        return self::$hasSiteColumn[$table] ??= Schema::hasColumn($table, 'site_id');
    }
}

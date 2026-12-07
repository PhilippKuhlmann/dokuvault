<?php

namespace App\Models\Scopes;

use App\Support\CustomerAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * A customer that belongs to teams the user is not in does not exist for
 * them: not in lists or the search, and its address answers 404 - the
 * route binding by slug goes through this scope too.
 *
 * The customer's data is hidden by OwnCustomerScope, with the same rule
 * (CustomerAccess). Archived customers are left out of lists the same way.
 */
class VisibleCustomerScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();
        $hidden = CustomerAccess::hiddenIdsQuery($user);

        if ($hidden) {
            $builder->whereNotIn($model->qualifyColumn('id'), $hidden);
        }

        // Archived customers are not in the lists - the one the request
        // works on stays (CustomerAccess::archivedExceptCurrent). Its page is
        // reached through Customer::resolveRouteBinding.
        if ($user && ($archiviert = CustomerAccess::archivedExceptCurrent())) {
            $builder->whereNotIn($model->qualifyColumn('id'), $archiviert);
        }
    }
}

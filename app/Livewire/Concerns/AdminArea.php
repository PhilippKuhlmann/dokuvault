<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Gate;

/**
 * A page of the admin area as a Livewire component.
 *
 * The route guards (isAdmin, can:admin_user) only run when the page is
 * first loaded. Livewire's later requests go to /livewire/update, which
 * re-applies auth and can: but not isAdmin - found in security audit run 2.
 * So both are asked again here, on every request, before anything happens.
 */
trait AdminArea
{
    /** The permission of this admin area, e.g. 'admin_user'. */
    abstract protected function adminPermission(): string;

    public function bootAdminArea(): void
    {
        abort_unless(auth()->user() && Gate::allows('admin_bereich'), 403);
        Gate::authorize($this->adminPermission());
    }
}

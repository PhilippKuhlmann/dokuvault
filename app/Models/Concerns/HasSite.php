<?php

namespace App\Models\Concerns;

use App\Models\Site;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The site a device stands at (column site_id).
 *
 * Sixteen kinds had the column but not the relation: $device->site was
 * null without a word, so the app showed no site for a computer, a printer
 * or a switch, and the PDF none for machines. The strict lazy-loading check
 * (AppServiceProvider) brought it up.
 */
trait HasSite
{
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}

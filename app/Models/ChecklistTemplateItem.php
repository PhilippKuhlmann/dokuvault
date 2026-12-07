<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCustomer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A step of a template - standard (customer_id null) or a customer's own. */
class ChecklistTemplateItem extends Model
{
    use OwnedByCustomer;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function template(): BelongsTo
    {
        return $this->belongsTo(ChecklistTemplate::class, 'checklist_template_id');
    }

    /** The standard steps (customer_id null) belong to every customer's template. */
    public static function sharesRowsWithoutCustomer(): bool
    {
        return true;
    }

    public function isStandard(): bool
    {
        return $this->customer_id === null;
    }
}

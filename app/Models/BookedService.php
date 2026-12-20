<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCustomer;
use App\Models\Concerns\TracksChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A customer has booked a service from the catalog. The row is the tick: no
 * row, not booked.
 */
class BookedService extends Model
{
    use OwnedByCustomer;
    use TracksChanges;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<ManagedService, $this> */
    public function managedService(): BelongsTo
    {
        return $this->belongsTo(ManagedService::class);
    }

    /** The row has no name of its own - the log names the service. */
    public function activityName(): ?string
    {
        return $this->managedService()->value('name');
    }
}

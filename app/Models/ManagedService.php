<?php

namespace App\Models;

use App\Models\Concerns\TracksChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A service the company offers its customers - patch management, monitoring,
 * checking backups (ADR-0019). The catalog applies to the whole installation
 * and is kept under Admin -> Auswahlmenüs -> Leistungen.
 *
 * Not to be confused with Service: that one is a role a server fulfils (DNS,
 * Hyper-V).
 */
class ManagedService extends Model
{
    use HasFactory;
    use TracksChanges;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /** @return HasMany<BookedService, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(BookedService::class);
    }
}

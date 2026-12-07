<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCustomer;
use App\Models\Concerns\TracksChanges;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class Mailbox extends Model
{
    use HasFactory, SoftDeletes;
    use OwnedByCustomer;
    use TracksChanges;

    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    /**
     * The password of the mailbox.
     *
     * It sat in plain text in the database until then - as the only password
     * in this application. A database dump therefore held it readable.
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            get: fn ($wert) => ! empty($wert) ? Crypt::decryptString($wert) : null,
            set: fn ($wert) => ! empty($wert) ? Crypt::encryptString($wert) : null,
        );
    }

    public function mailboxProvider(): BelongsTo
    {
        return $this->belongsTo(MailboxProvider::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}

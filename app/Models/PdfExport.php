<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCustomer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * A job for a customer's PDF export.
 *
 * Not an inventory object, hence no soft delete and no trash: an expired
 * PDF simply disappears.
 */
class PdfExport extends Model
{
    use OwnedByCustomer;

    /** Ordering a PDF is reading the documentation (CustomerAccess level "read"). */
    public static function writtenWhileReading(): bool
    {
        return true;
    }

    /** The customer documentation as a PDF. */
    public const KIND_PDF = 'pdf';

    /** A customer export: the encrypted ZIP, with the PDF inside (ADR-0013). */
    public const KIND_ARCHIVE = 'archiv';

    public const OFFEN = 'offen';

    public const LAEUFT = 'laeuft';

    public const FERTIG = 'fertig';

    public const FEHLER = 'fehler';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'finished_at' => 'datetime',
        'size' => 'integer',
        'options' => 'array',
    ];

    /**
     * The file holds every password of a customer in plain text - it goes
     * with its row, wherever the row is deleted from.
     */
    protected static function booted(): void
    {
        static::deleting(function (PdfExport $export) {
            if ($export->path) {
                Storage::disk('local')->delete($export->path);
            }
        });
    }

    /** Whatever was ordered before this moment is past the retention. */
    public static function cutoff(): Carbon
    {
        return now()->subHours(Setting::pdfHours());
    }

    /**
     * Still within the retention. pdf:purge deletes once an hour, and not at
     * all where the cron line is missing - nobody gets to see or collect an
     * expired one either way.
     */
    public function scopeCurrent($query)
    {
        return $query->where('created_at', '>=', self::cutoff());
    }

    public function isExpired(): bool
    {
        return (bool) $this->created_at?->lt(self::cutoff());
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Only the PDFs - what Kunde › PDF and the app show. */
    public function scopeDocuments($query)
    {
        return $query->where('kind', self::KIND_PDF);
    }

    /** Only the customer exports - what Admin › Kunden shows. */
    public function scopeArchives($query)
    {
        return $query->where('kind', self::KIND_ARCHIVE);
    }

    /** Whether the sheet carries the passwords - it does unless ordered without (ADR-0014). */
    public function withSecrets(): bool
    {
        return (bool) ($this->options['secrets'] ?? true);
    }

    /**
     * The chapters ordered, as keys of CustomerPdf::CHAPTERS - null for all.
     *
     * @return list<string>|null
     */
    public function chapters(): ?array
    {
        return $this->options['chapters'] ?? null;
    }

    /** The name of the PDF on the user's disk - it says when the passwords are missing. */
    public function downloadName(string $customerName): string
    {
        return Str::slug($customerName).'-dokumentation'.($this->withSecrets() ? '' : '-ohne-kennwoerter').'.pdf';
    }

    /** The line in the activity log for its download, web and app alike. */
    public function downloadLog(): string
    {
        return $this->withSecrets() ? 'PDF mit Zugangsdaten heruntergeladen' : 'PDF ohne Kennwörter heruntergeladen';
    }

    public function isArchive(): bool
    {
        return $this->kind === self::KIND_ARCHIVE;
    }

    public function istFertig(): bool
    {
        return $this->status === self::FERTIG;
    }

    public function laeuftNoch(): bool
    {
        return in_array($this->status, [self::OFFEN, self::LAEUFT], true);
    }

    /**
     * Has the job been waiting too long without anyone working on it?
     *
     * If the cron line is missing on the server it stays on "open" forever -
     * then the display should say so instead of spinning endlessly.
     */
    public function haengt(): bool
    {
        return $this->laeuftNoch() && $this->created_at?->lt(now()->subMinutes(5));
    }

    public function groesseLesbar(): ?string
    {
        return $this->size ? number_format($this->size / 1048576, 1, ',', '.').' MB' : null;
    }
}

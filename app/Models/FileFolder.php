<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCustomer;
use App\Models\Concerns\TracksChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * A folder under Dateien.
 *
 * Only order in the database: the files stay in {customer}/files/ on disk,
 * moving one changes a column, not a path. Folders nest; a folder holds
 * subfolders and files.
 *
 * No trash: a folder can only be deleted when it is empty, and an empty
 * folder holds nothing one could want back - docs/adr/0010.
 */
class FileFolder extends Model
{
    use OwnedByCustomer;
    use TracksChanges;

    /** Deep enough for "Kunde › VPN › OTP-Codes › 2026", flat enough to stay findable. */
    public const MAX_DEPTH = 5;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    /**
     * The way from the top down to this folder, this one included.
     *
     * Walked one query per level - the depth is capped, so that is at most
     * MAX_DEPTH queries.
     *
     * @return Collection<int, FileFolder>
     */
    public function path(): Collection
    {
        $weg = collect([$this]);
        $ordner = $this;

        while ($ordner->parent_id !== null && $weg->count() <= self::MAX_DEPTH) {
            $ordner = self::where('customer_id', $this->customer_id)->find($ordner->parent_id);
            if (! $ordner) {
                break;
            }
            $weg->prepend($ordner);
        }

        return $weg;
    }

    /** Level of this folder: 1 directly under Dateien. */
    public function depth(): int
    {
        return $this->path()->count();
    }

    /**
     * Whether $kandidat is this folder or lies somewhere below it - a folder
     * must not be moved into itself.
     */
    public function containsOrIs(FileFolder $kandidat): bool
    {
        return $kandidat->path()->contains(fn ($o) => $o->id === $this->id);
    }

    /** Nothing in it: no subfolder, no file outside the trash. */
    public function isEmpty(): bool
    {
        return ! $this->children()->exists() && ! $this->files()->exists();
    }

    /**
     * Every folder of a customer as "A › B › C", sorted - for the
     * "Verschieben nach" choice.
     *
     * @return array<int, string> id => path
     */
    public static function choicesFor(int $customerId): array
    {
        $alle = self::where('customer_id', $customerId)->get(['id', 'parent_id', 'name'])->keyBy('id');

        $pfad = function (FileFolder $o) use ($alle): string {
            $teile = [$o->name];
            $tiefe = 0;
            while ($o->parent_id !== null && $alle->has($o->parent_id) && $tiefe++ < self::MAX_DEPTH) {
                $o = $alle[$o->parent_id];
                array_unshift($teile, $o->name);
            }

            return implode(' › ', $teile);
        };

        return $alle->map($pfad)->sort(SORT_NATURAL | SORT_FLAG_CASE)->all();
    }
}

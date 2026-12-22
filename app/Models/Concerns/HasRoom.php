<?php

namespace App\Models\Concerns;

use App\Models\Room;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The room something stands in (column room_id, optional - ADR-0018).
 *
 * A device mounted in a rack needs none of its own: it stands where the rack
 * stands. An entry on the device wins over the rack's.
 *
 * @property int|null $room_id
 */
trait HasRoom
{
    public static function bootHasRoom(): void
    {
        // A room belongs to one site. Whoever moves a device to another one -
        // an agent, the app, the form - leaves the room behind.
        static::saving(function (self $model) {
            // A room in the trash shows as "no room" in every form. Saving
            // such a form must not make that true: the room may come back.
            if ($model->exists && blank($model->room_id) && $model->isDirty('room_id') && ! $model->isDirty('site_id')
                && Room::onlyTrashed()->whereKey($model->getOriginal('room_id'))->exists()) {
                $model->room_id = $model->getOriginal('room_id');
            }

            if (filled($model->room_id)
                && $model->isDirty(['site_id', 'room_id'])
                && (int) Room::withTrashed()->whereKey($model->room_id)->value('site_id') !== (int) $model->site_id) {
                $model->room_id = null;
            }
        });
    }

    /** @return BelongsTo<Room, $this> */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /** Its own room, else the one of the rack it is mounted in. */
    public function currentRoom(): ?Room
    {
        return $this->room
            ?? (method_exists($this, 'mountedRack') ? $this->mountedRack()?->room : null);
    }

    public function roomName(): ?string
    {
        return $this->currentRoom()?->label();
    }

    /**
     * Everything known about where it stands, for the tooltip of "Ort":
     * "Serverraum (EG) · Rack HH-01 · HE 4–5 · Vorderseite". Null when
     * neither room nor rack is known.
     */
    public function placeTitle(): ?string
    {
        return implode(' · ', array_filter([
            $this->roomName(),
            method_exists($this, 'mountLocation') ? $this->mountLocation() : null,
        ])) ?: null;
    }
}

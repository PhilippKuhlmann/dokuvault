<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCustomer;
use App\Models\Concerns\TracksChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * A room of a site - "Serverraum", "Empfang" (ADR-0018).
 *
 * Optional throughout: a device without a room is documented just as before.
 * What has a room says so through HasRoom.
 */
class Room extends Model
{
    use HasFactory, SoftDeletes;
    use OwnedByCustomer;
    use TracksChanges;

    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    /**
     * Everything that can stand in a room: type slug => model. In the order
     * of the sidebar, so the room lists its contents the way the menu does.
     *
     * @var array<string, class-string<Model>>
     */
    public const CONTENTS = [
        'firewall' => Firewall::class,
        'router' => Router::class,
        'networkswitch' => NetworkSwitch::class,
        'accesspoint' => Accesspoint::class,
        'rack' => Rack::class,
        'patchpanel' => PatchPanel::class,
        'server' => Server::class,
        'nas' => NAS::class,
        'ups' => Ups::class,
        'computer' => Computer::class,
        'printer' => Printer::class,
        'scanner' => Scanner::class,
        'iotdevice' => IoTDevice::class,
        'machine' => Machine::class,
        'otherclient' => OtherClient::class,
        'phonesystem' => PhoneSystem::class,
        'phone' => Phone::class,
        'dect' => DECT::class,
        'recorder' => Recorder::class,
        'camera' => Camera::class,
    ];

    protected static function booted(): void
    {
        // One relation per kind, named "room_{slug}", so a list of rooms
        // loads all contents in one query per kind instead of per room.
        foreach (self::CONTENTS as $slug => $class) {
            static::resolveRelationUsing('room_'.$slug, fn (self $room): HasMany => $room->hasMany($class));
        }

        // The site of a room was corrected: what stands in it stands at that
        // site too - also what lies in the trash, or it would come back without
        // its room. Through the models, so each change is in the log.
        static::updated(function (self $room) {
            if (! $room->wasChanged('site_id')) {
                return;
            }

            foreach (self::CONTENTS as $class) {
                $class::withTrashed()->where('room_id', $room->id)->get()->each->update(['site_id' => $room->site_id]);
            }
        });
    }

    /**
     * What a list of rooms has to load for contents().
     *
     * @return list<string>
     */
    public static function contentRelations(): array
    {
        return [
            ...array_map(fn (string $slug) => 'room_'.$slug, array_keys(self::CONTENTS)),
            'room_rack.items.device',
        ];
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<Site, $this> */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /** "Serverraum (EG)" - the floor tells two rooms of one name apart. */
    public function label(): string
    {
        return filled($this->floor) ? $this->name.' ('.$this->floor.')' : $this->name;
    }

    /**
     * What stands in this room, by type slug; kinds without an entry are
     * missing. A device mounted in a rack of this room counts as well, unless
     * it names a room of its own (HasRoom::currentRoom, the same rule the
     * other way round).
     *
     * @return Collection<string, Collection<int, Model>>
     */
    public function contents(): Collection
    {
        $mounted = $this->getRelationValue('room_rack')
            ->flatMap->items
            ->pluck('device')
            ->filter(fn (?Model $device) => $device !== null
                && in_array($device::class, self::CONTENTS, true)
                && $device->getAttribute('room_id') === null);

        return collect(self::CONTENTS)
            ->map(fn (string $class, string $slug) => $this->getRelationValue('room_'.$slug)
                ->concat($mounted->filter(fn (Model $device) => $device::class === $class))
                ->sortBy(fn ($entry) => (string) $entry->activityName(), SORT_NATURAL | SORT_FLAG_CASE)
                ->values())
            ->filter(fn (Collection $entries) => $entries->isNotEmpty());
    }
}

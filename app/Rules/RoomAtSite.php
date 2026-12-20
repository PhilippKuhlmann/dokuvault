<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

/**
 * The chosen room belongs to the chosen site. BelongsToCustomer beside it
 * keeps rooms of other customers out; this one keeps the two fields from
 * contradicting each other.
 */
class RoomAtSite implements ValidationRule
{
    public function __construct(private readonly mixed $siteId) {}

    /**
     * The rules of a room field - the same for every kind of device.
     *
     * @return list<string|ValidationRule>
     */
    public static function rules(mixed $siteId): array
    {
        return ['nullable', new BelongsToCustomer('rooms'), new self($siteId)];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Without a site that field reports its own error.
        if (empty($value) || empty($this->siteId)) {
            return;
        }

        if (! DB::table('rooms')->where('id', $value)->where('site_id', $this->siteId)->exists()) {
            $fail(__('Der Raum gehört nicht zum gewählten Standort.'));
        }
    }
}

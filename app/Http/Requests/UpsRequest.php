<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesProcurement;
use App\Rules\BelongsToCustomer;
use App\Rules\RoomAtSite;
use Illuminate\Foundation\Http\FormRequest;

class UpsRequest extends FormRequest
{
    use ValidatesProcurement;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', new BelongsToCustomer('sites')],
            'room_id' => RoomAtSite::rules($this->input('site_id')),
            'name' => 'required|max:255',
            'manufacturer' => 'max:255',
            'model' => 'max:255',
            'serialNumber' => 'max:255',
            'firmware' => 'max:255',
            'capacity' => 'max:255',
            'runtime' => 'max:255',
            'notes' => 'nullable',
            ...$this->procurementRules(),
        ];
    }

    public function attributes(): array
    {
        return ['site_id' => 'Standort', 'room_id' => 'Raum', 'name' => 'Name', 'manufacturer' => 'Hersteller', 'model' => 'Modell', 'serialNumber' => 'Seriennummer', 'firmware' => 'Firmware', 'ip' => 'IP', 'capacity' => 'Kapazität', 'runtime' => 'Laufzeit', 'notes' => 'Notizen',
            ...$this->procurementLabels()];
    }
}

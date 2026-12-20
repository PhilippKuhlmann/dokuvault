<?php

namespace App\Http\Requests;

use App\Rules\BelongsToCustomer;
use App\Rules\RoomAtSite;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PatchPanelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'site_id' => ['required', new BelongsToCustomer('sites')],
            'room_id' => RoomAtSite::rules($this->input('site_id')),
            'name' => 'required|max:255',
            // 96 ports covers even the largest panels; above that the
            // Zeichnung ohnehin unlesbar.
            'port_count' => 'required|integer|between:1,96',
            'height_units' => 'required|integer|between:1,10',
            'manufacturer' => 'nullable|max:255',
            'model' => 'nullable|max:255',
            'note' => 'nullable',
        ];
    }

    public function attributes(): array
    {
        return [
            'site_id' => 'Standort',
            'room_id' => 'Raum',
            'name' => 'Name',
            'port_count' => 'Portanzahl',
            'height_units' => 'Höheneinheiten',
            'manufacturer' => 'Hersteller',
            'model' => 'Modell',
            'note' => 'Notiz',
        ];
    }
}

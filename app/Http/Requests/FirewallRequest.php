<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesProcurement;
use App\Rules\BelongsToCustomer;
use App\Rules\RoomAtSite;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FirewallRequest extends FormRequest
{
    use ValidatesProcurement;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array|string>
     */
    public function rules()
    {
        return [
            'site_id' => ['required', new BelongsToCustomer('sites')],
            'room_id' => RoomAtSite::rules($this->input('site_id')),
            'name' => 'required|max:255',
            'manufacturer' => 'nullable|max:255',
            'model' => 'nullable|max:255',
            'serialNumber' => 'nullable|max:255',
            'firmware' => 'nullable|max:255',
            'management_url' => 'nullable|max:255',
            // Unlike on the router not mandatory: the password may live in
            // the password manager and only be linked here.
            'port' => 'nullable|numeric',
            'form_factor' => ['nullable', Rule::in(array_keys(config('custom.firewall_form_factors')))],
            'url_user' => 'nullable|max:255',
            'url_external' => 'nullable|max:255',
            'usc_pin' => 'nullable|max:255',
            'cloud_backup_password' => 'nullable|max:255',
            'subscription_until' => 'nullable|date',
            'height_units' => 'nullable|integer|min:1|max:48',
            'full_depth' => 'nullable|boolean',
            'notes' => 'nullable',
            ...$this->procurementRules(),
        ];
    }

    public function attributes()
    {
        return [
            'site_id' => 'Standort',
            'room_id' => 'Raum',
            'name' => 'Name',
            'manufacturer' => 'Hersteller',
            'model' => 'Modell',
            'serialNumber' => 'Seriennummer',
            'firmware' => 'Firmware',
            'management_url' => 'Verwaltungsoberfläche',
            'port' => 'Port',
            'form_factor' => 'Bauform',
            'url_user' => 'Benutzerportal',
            'url_external' => 'Externer Zugang',
            'usc_pin' => 'USC-PIN',
            'cloud_backup_password' => 'Cloud-Backup-Kennwort',
            'subscription_until' => 'Subscription bis',
            'height_units' => 'Höheneinheiten',
            'full_depth' => 'Volle Tiefe',
            'notes' => 'Notizen',
            ...$this->procurementLabels(),
        ];
    }
}

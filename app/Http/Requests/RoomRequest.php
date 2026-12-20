<?php

namespace App\Http\Requests;

use App\Rules\BelongsToCustomer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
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
            'name' => 'required|max:255',
            'floor' => 'nullable|max:255',
            'note' => 'nullable|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'site_id' => 'Standort',
            'name' => 'Name',
            'floor' => 'Etage',
            'note' => 'Notiz',
        ];
    }
}

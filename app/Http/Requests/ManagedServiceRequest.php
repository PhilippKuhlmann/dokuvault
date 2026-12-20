<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManagedServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255', Rule::unique('managed_services', 'name')->ignore($this->route('managedService'))],
            'description' => ['nullable', 'max:255'],
        ];
    }
}

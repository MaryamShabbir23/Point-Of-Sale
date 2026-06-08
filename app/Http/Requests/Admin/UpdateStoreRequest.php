<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'address'          => 'nullable|string|max:500',
            'phone'            => 'nullable|string|max:30',
            'email'            => 'nullable|email|max:255',
            'timezone'         => 'nullable|string|max:50',
            'currency'         => 'nullable|string|max:10',
            'default_tax_rate' => 'nullable|numeric|min:0|max:100',
        ];
    }
}

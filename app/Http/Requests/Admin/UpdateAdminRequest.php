<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email,' . $this->input('id'),
            'mobile'   => 'nullable|numeric',
            'roles_id' => 'required|exists:roles,id',
            'store_id' => 'nullable|exists:stores,id',
        ];
    }
}

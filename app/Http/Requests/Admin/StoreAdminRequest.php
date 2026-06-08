<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdminRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8',
            'mobile'   => 'required|numeric',
            'roles_id' => 'required|exists:roles,id',
            'store_id' => 'nullable|exists:stores,id',
        ];
    }
}

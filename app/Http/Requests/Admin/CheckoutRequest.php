<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'cash_tendered'      => 'required|numeric|min:0',
            'customer_id'        => 'nullable|integer|exists:customers,id',
            'note'               => 'nullable|string|max:500',
            'discount_type'      => 'nullable|in:fixed,percent',
            'discount_amount'    => 'nullable|numeric|min:0|max:20000',
        ];
    }
}

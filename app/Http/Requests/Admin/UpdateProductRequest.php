<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'                => 'required|string|max:255',
            'barcode'             => 'nullable|string|max:100',
            'sku'                 => 'nullable|string|max:100',
            'unit'                => 'nullable|string|max:50',
            'description'         => 'nullable|string|max:1000',
            'category_id'         => 'nullable|integer|exists:categories,id',
            'price'               => 'required|numeric|min:0',
            'cost_price'          => 'required|numeric|min:0',
            'stock_quantity'      => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'images'              => 'nullable|array',
            'images.*'            => 'image|max:5120',
        ];
    }
}

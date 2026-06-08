<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'                => $this->uuid,
            'store_id'            => $this->store_id,
            'category_id'         => $this->category_id,
            'name'                => $this->name,
            'barcode'             => $this->barcode,
            'sku'                 => $this->sku,
            'unit'                => $this->unit,
            'description'         => $this->description,
            'price'               => (float) $this->price,
            'cost_price'          => (float) $this->cost_price,
            'stock_quantity'      => $this->stock_quantity,
            'low_stock_threshold' => $this->low_stock_threshold,
            'is_active'           => $this->is_active,
            'sync_status'         => $this->sync_status,
            'last_synced_at'      => $this->last_synced_at?->toIso8601String(),
            'created_at'          => $this->created_at?->toIso8601String(),
            'updated_at'          => $this->updated_at?->toIso8601String(),
        ];
    }
}

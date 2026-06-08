<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'         => $this->uuid,
            'product_id'   => $this->product_id,
            'product_name' => $this->product_name,
            'barcode'      => $this->barcode,
            'quantity'     => $this->quantity,
            'unit_price'   => (float) $this->unit_price,
            'cost_price'   => (float) $this->cost_price,
            'subtotal'     => (float) $this->subtotal,
        ];
    }
}

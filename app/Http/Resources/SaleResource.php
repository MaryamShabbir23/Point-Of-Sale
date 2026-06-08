<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'            => $this->uuid,
            'store_id'        => $this->store_id,
            'cashier_id'      => $this->cashier_id,
            'customer_id'     => $this->customer_id,
            'subtotal'        => (float) $this->subtotal,
            'tax'             => (float) $this->tax,
            'discount_type'   => $this->discount_type,
            'discount_amount' => (float) $this->discount_amount,
            'total'           => (float) $this->total,
            'payment_method'  => $this->payment_method,
            'cash_tendered'   => (float) $this->cash_tendered,
            'change_amount'   => (float) $this->change_amount,
            'status'          => $this->status,
            'note'            => $this->note,
            'items'           => SaleItemResource::collection($this->whenLoaded('items')),
            'sync_status'     => $this->sync_status,
            'last_synced_at'  => $this->last_synced_at?->toIso8601String(),
            'created_at'      => $this->created_at?->toIso8601String(),
            'updated_at'      => $this->updated_at?->toIso8601String(),
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'           => $this->uuid,
            'store_id'       => $this->store_id,
            'name'           => $this->name,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'address'        => $this->address,
            'credit_limit'   => (float) $this->credit_limit,
            'balance'        => (float) $this->balance,
            'is_active'      => $this->is_active,
            'sync_status'    => $this->sync_status,
            'last_synced_at' => $this->last_synced_at?->toIso8601String(),
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}

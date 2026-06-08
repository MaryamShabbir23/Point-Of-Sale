<?php

namespace App\Listeners;

use App\Events\ProductUpdated;
use App\Models\SyncQueue;

class QueueProductForSync
{
    public function handle(ProductUpdated $event): void
    {
        $product = $event->product;

        // Upsert: if a pending entry already exists for this product, replace it
        SyncQueue::updateOrCreate(
            [
                'store_id'    => $product->store_id,
                'entity_type' => 'Product',
                'entity_uuid' => $product->uuid,
                'status'      => 'pending',
            ],
            [
                'action'  => 'update',
                'payload' => $product->toArray(),
            ]
        );
    }
}

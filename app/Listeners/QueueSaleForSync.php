<?php

namespace App\Listeners;

use App\Events\SaleCompleted;
use App\Models\SyncQueue;

class QueueSaleForSync
{
    public function handle(SaleCompleted $event): void
    {
        $sale = $event->sale;

        SyncQueue::create([
            'store_id'    => $sale->store_id,
            'entity_type' => 'Sale',
            'entity_uuid' => $sale->uuid,
            'action'      => 'create',
            'payload'     => $sale->load('items')->toArray(),
            'status'      => 'pending',
        ]);
    }
}

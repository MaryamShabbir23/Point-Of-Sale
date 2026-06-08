<?php

namespace App\Services;

use App\Models\SyncQueue;
use Illuminate\Database\Eloquent\Collection;

class SyncQueueService
{
    public function enqueue(
        int    $storeId,
        string $entityType,
        string $entityUuid,
        string $action,
        array  $payload,
    ): SyncQueue {
        // If a pending entry for this entity+action already exists, replace payload
        return SyncQueue::updateOrCreate(
            [
                'store_id'    => $storeId,
                'entity_type' => $entityType,
                'entity_uuid' => $entityUuid,
                'action'      => $action,
                'status'      => 'pending',
            ],
            [
                'payload'           => $payload,
                'attempts'          => 0,
                'last_attempted_at' => null,
                'error_message'     => null,
            ]
        );
    }

    public function getPendingForStore(int $storeId, int $limit = 50): Collection
    {
        return SyncQueue::where('store_id', $storeId)
            ->where('status', 'pending')
            ->orderBy('created_at')
            ->limit($limit)
            ->get();
    }

    public function getFailedForStore(int $storeId): Collection
    {
        return SyncQueue::where('store_id', $storeId)
            ->where('status', 'failed')
            ->orderBy('last_attempted_at')
            ->get();
    }

    public function resetFailedForRetry(int $storeId, int $maxAttempts = 5): int
    {
        return SyncQueue::where('store_id', $storeId)
            ->where('status', 'failed')
            ->where('attempts', '<', $maxAttempts)
            ->update(['status' => 'pending', 'error_message' => null]);
    }

    public function countPendingForStore(int $storeId): int
    {
        return SyncQueue::where('store_id', $storeId)->where('status', 'pending')->count();
    }

    public function purgeCompletedForStore(int $storeId, int $daysOld = 30): int
    {
        return SyncQueue::where('store_id', $storeId)
            ->where('status', 'synced')
            ->where('updated_at', '<', now()->subDays($daysOld))
            ->delete();
    }
}

<?php

namespace App\Jobs;

use App\Models\SyncQueue;
use App\Services\SyncManagerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessSyncQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(public readonly int $storeId) {}

    public function handle(SyncManagerService $syncManager): void
    {
        $syncManager->uploadPendingForStore($this->storeId);
    }

    public function failed(\Throwable $e): void
    {
        // Mark all processing items for this store as failed
        SyncQueue::where('store_id', $this->storeId)
            ->where('status', 'processing')
            ->each(fn($item) => $item->markFailed($e->getMessage()));
    }
}

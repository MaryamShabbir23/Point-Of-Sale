<?php

namespace App\Jobs;

use App\Models\SyncQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RetryFailedSync implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly int $storeId,
        public readonly int $maxAttempts = 5,
    ) {}

    public function handle(): void
    {
        // Reset failed items that haven't exceeded max attempts back to pending
        SyncQueue::where('store_id', $this->storeId)
            ->where('status', 'failed')
            ->where('attempts', '<', $this->maxAttempts)
            ->update(['status' => 'pending', 'error_message' => null]);

        // Re-dispatch the main sync job
        ProcessSyncQueue::dispatch($this->storeId);
    }
}

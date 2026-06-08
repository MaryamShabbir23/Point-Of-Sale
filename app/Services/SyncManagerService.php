<?php

namespace App\Services;

use App\Models\SyncLog;
use App\Models\SyncQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Orchestrates upload and download sync operations between this store and
 * the central server. When SYNC_SERVER_URL is not set, operates in local-only
 * mode: items are queued but never sent externally.
 */
class SyncManagerService
{
    private ?string $serverUrl;
    private ?string $serverToken;
    private int     $batchSize;
    private int     $maxAttempts;

    public function __construct(
        private readonly SyncQueueService      $queueService,
        private readonly ConflictResolverService $conflictResolver,
    ) {
        $this->serverUrl   = config('sync.server_url');
        $this->serverToken = config('sync.server_token');
        $this->batchSize   = (int) config('sync.batch_size', 50);
        $this->maxAttempts = (int) config('sync.max_attempts', 5);
    }

    /**
     * Upload all pending items for a store to the central server.
     * Safe to call even when server_url is not configured (no-op).
     */
    public function uploadPendingForStore(int $storeId): void
    {
        if (!$this->serverUrl) {
            Log::info("Sync: server_url not configured. Queue maintained locally for store {$storeId}.");
            return;
        }

        $items = $this->queueService->getPendingForStore($storeId, $this->batchSize);

        if ($items->isEmpty()) return;

        $log = SyncLog::create([
            'store_id'        => $storeId,
            'direction'       => 'upload',
            'entity_type'     => 'batch',
            'sync_started_at' => now(),
            'status'          => 'running',
        ]);

        $processed = $succeeded = $failed = 0;

        foreach ($items as $item) {
            $item->markProcessing();
            $processed++;

            try {
                $response = Http::withToken($this->serverToken)
                    ->timeout(30)
                    ->post("{$this->serverUrl}/api/sync/receive", [
                        'store_id'    => $storeId,
                        'entity_type' => $item->entity_type,
                        'entity_uuid' => $item->entity_uuid,
                        'action'      => $item->action,
                        'payload'     => $item->payload,
                    ]);

                if ($response->successful()) {
                    $item->markSynced();
                    $this->markEntitySynced($item->entity_type, $item->entity_uuid);
                    $succeeded++;
                } else {
                    $item->markFailed("HTTP {$response->status()}: {$response->body()}");
                    $failed++;
                }
            } catch (\Throwable $e) {
                $item->markFailed($e->getMessage());
                $failed++;
                Log::error("Sync upload failed for {$item->entity_type} {$item->entity_uuid}", [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $log->complete($processed, $succeeded, $failed);
    }

    /**
     * Download updated records from the server for a store.
     * Applies conflict resolution when a local record has also been modified.
     */
    public function downloadForStore(int $storeId, string $entityType, ?string $since = null): array
    {
        if (!$this->serverUrl) {
            return ['downloaded' => 0, 'conflicts' => 0];
        }

        $log = SyncLog::create([
            'store_id'        => $storeId,
            'direction'       => 'download',
            'entity_type'     => $entityType,
            'sync_started_at' => now(),
            'status'          => 'running',
        ]);

        try {
            $response = Http::withToken($this->serverToken)
                ->timeout(60)
                ->get("{$this->serverUrl}/api/sync/push", [
                    'store_id'    => $storeId,
                    'entity_type' => $entityType,
                    'since'       => $since,
                ]);

            if (!$response->successful()) {
                $log->complete(0, 0, 1);
                $log->update(['error_message' => "HTTP {$response->status()}"]);
                return ['downloaded' => 0, 'conflicts' => 0];
            }

            $records   = $response->json('data', []);
            $downloaded = 0;
            $conflicts  = 0;

            $entityConfig = config("sync.entities.{$entityType}");
            $modelClass   = $entityConfig['model'] ?? null;

            if (!$modelClass) {
                $log->complete(0, 0, 1);
                return ['downloaded' => 0, 'conflicts' => 0];
            }

            foreach ($records as $remote) {
                $local = $modelClass::where('uuid', $remote['uuid'])->first();

                if ($local && $local->sync_status === 'pending') {
                    // Conflict: local changes not yet synced
                    $winning = $this->conflictResolver->resolve($local, $remote);
                    $local->update($winning);
                    $conflicts++;
                } elseif ($local) {
                    $local->update($remote);
                } else {
                    $modelClass::create($remote);
                }

                $downloaded++;
            }

            $log->complete($downloaded, $downloaded - $conflicts, $conflicts);

            return ['downloaded' => $downloaded, 'conflicts' => $conflicts];

        } catch (\Throwable $e) {
            $log->complete(0, 0, 1);
            $log->update(['error_message' => $e->getMessage()]);
            Log::error("Sync download failed for {$entityType}", ['error' => $e->getMessage()]);
            return ['downloaded' => 0, 'conflicts' => 0];
        }
    }

    private function markEntitySynced(string $entityType, string $uuid): void
    {
        $entityConfig = config("sync.entities.{$entityType}");
        if (!$entityConfig) return;

        $model = ($entityConfig['model'])::where('uuid', $uuid)->first();
        if ($model && method_exists($model, 'markSynced')) {
            $model->markSynced();
        }
    }
}

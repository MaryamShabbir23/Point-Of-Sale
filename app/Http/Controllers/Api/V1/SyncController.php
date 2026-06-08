<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessSyncQueue;
use App\Jobs\RetryFailedSync;
use App\Services\SyncManagerService;
use App\Services\SyncQueueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function __construct(
        private SyncQueueService  $queueService,
        private SyncManagerService $syncManager,
    ) {}

    /** GET /api/v1/sync/status?store_id=X */
    public function status(Request $request): JsonResponse
    {
        $storeId = $request->integer('store_id');

        return response()->json([
            'store_id'       => $storeId,
            'pending_count'  => $this->queueService->countPendingForStore($storeId),
            'failed_items'   => $this->queueService->getFailedForStore($storeId)->count(),
        ]);
    }

    /** POST /api/v1/sync/trigger — dispatch upload job for a store */
    public function trigger(Request $request): JsonResponse
    {
        $storeId = $request->integer('store_id');
        ProcessSyncQueue::dispatch($storeId);
        return response()->json(['message' => 'Sync job dispatched.']);
    }

    /** POST /api/v1/sync/retry — reset failed items and re-dispatch */
    public function retry(Request $request): JsonResponse
    {
        $storeId = $request->integer('store_id');
        RetryFailedSync::dispatch($storeId);
        return response()->json(['message' => 'Retry job dispatched.']);
    }

    /**
     * POST /api/v1/sync/receive — central server endpoint that receives
     * records uploaded by a store POS instance.
     */
    public function receive(Request $request): JsonResponse
    {
        $request->validate([
            'store_id'    => 'required|integer|exists:stores,id',
            'entity_type' => 'required|string',
            'entity_uuid' => 'required|uuid',
            'action'      => 'required|in:create,update,delete',
            'payload'     => 'required|array',
        ]);

        // This endpoint is implemented on the central server side.
        // Here it acts as a stub for the local POS API surface.
        return response()->json(['message' => 'Received.'], 200);
    }
}

<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\SaleController;
use App\Http\Controllers\Api\V1\SyncController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Version 1
|--------------------------------------------------------------------------
|
| All routes are prefixed /api/v1 (via bootstrap/app.php routing config).
| Authentication uses Laravel Sanctum (token-based).
|
*/

// ── Public ──────────────────────────────────────────────────────────────────
Route::prefix('v1')->group(function () {

    Route::post('auth/login',  [AuthController::class, 'login']);

    // ── Authenticated ────────────────────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me',      [AuthController::class, 'me']);

        // Products
        Route::get('products',          [ProductController::class, 'index']);
        Route::get('products/pending',  [ProductController::class, 'pending']);
        Route::get('products/{uuid}',   [ProductController::class, 'show']);

        // Sales
        Route::get('sales',             [SaleController::class, 'index']);
        Route::post('sales',            [SaleController::class, 'store']);
        Route::get('sales/pending',     [SaleController::class, 'pending']);
        Route::get('sales/{uuid}',      [SaleController::class, 'show']);

        // Sync
        Route::get('sync/status',       [SyncController::class, 'status']);
        Route::post('sync/trigger',     [SyncController::class, 'trigger']);
        Route::post('sync/retry',       [SyncController::class, 'retry']);
        Route::post('sync/receive',     [SyncController::class, 'receive']);
    });
});

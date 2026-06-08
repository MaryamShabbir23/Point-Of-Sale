<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Conflict Resolution Strategy
    |--------------------------------------------------------------------------
    | 'server_wins'  — the central server record always overrides local changes.
    | 'latest_wins'  — whichever record has the later updated_at timestamp wins.
    */
    'conflict_strategy' => env('SYNC_CONFLICT_STRATEGY', 'latest_wins'),

    /*
    |--------------------------------------------------------------------------
    | Sync API Endpoint
    |--------------------------------------------------------------------------
    | The URL of the central sync server. When null the system operates in
    | fully offline mode (records queue locally, never pushed remotely).
    */
    'server_url' => env('SYNC_SERVER_URL', null),

    /*
    |--------------------------------------------------------------------------
    | Sync API Token
    |--------------------------------------------------------------------------
    */
    'server_token' => env('SYNC_SERVER_TOKEN', null),

    /*
    |--------------------------------------------------------------------------
    | Maximum Retry Attempts
    |--------------------------------------------------------------------------
    | How many times a failed sync item is retried before being abandoned.
    */
    'max_attempts' => env('SYNC_MAX_ATTEMPTS', 5),

    /*
    |--------------------------------------------------------------------------
    | Batch Size
    |--------------------------------------------------------------------------
    | Number of records to upload in one request.
    */
    'batch_size' => env('SYNC_BATCH_SIZE', 50),

    /*
    |--------------------------------------------------------------------------
    | Offline Grace Period (hours)
    |--------------------------------------------------------------------------
    | How many hours the system can operate without a successful sync before
    | raising a warning.
    */
    'offline_grace_hours' => env('SYNC_OFFLINE_GRACE_HOURS', 24),

    /*
    |--------------------------------------------------------------------------
    | Syncable Entity Types
    |--------------------------------------------------------------------------
    | Maps entity class names to their model classes and sync directions.
    */
    'entities' => [
        'Sale' => [
            'model'     => \App\Models\Sale::class,
            'direction' => 'upload',       // POS → server
            'with'      => ['items'],
        ],
        'Customer' => [
            'model'     => \App\Models\Customer::class,
            'direction' => 'both',         // bidirectional
            'with'      => [],
        ],
        'Product' => [
            'model'     => \App\Models\Product::class,
            'direction' => 'download',     // server → POS
            'with'      => [],
        ],
        'StockMovement' => [
            'model'     => \App\Models\StockMovement::class,
            'direction' => 'upload',
            'with'      => [],
        ],
        'Expense' => [
            'model'     => \App\Models\Expense::class,
            'direction' => 'upload',
            'with'      => [],
        ],
    ],

];

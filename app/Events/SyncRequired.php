<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SyncRequired
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int    $storeId,
        public readonly string $entityType,
        public readonly string $entityUuid,
        public readonly string $action,   // create | update | delete
    ) {}
}

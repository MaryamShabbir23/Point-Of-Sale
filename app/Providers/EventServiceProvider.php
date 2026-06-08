<?php

namespace App\Providers;

use App\Events\ProductUpdated;
use App\Events\SaleCompleted;
use App\Listeners\QueueProductForSync;
use App\Listeners\QueueSaleForSync;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        SaleCompleted::class => [
            QueueSaleForSync::class,
        ],
        ProductUpdated::class => [
            QueueProductForSync::class,
        ],
    ];

    public function boot(): void {}

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}

<?php

namespace App\Providers;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\SaleRepositoryInterface;
use App\Repositories\Contracts\StoreRepositoryInterface;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\CustomerRepository;
use App\Repositories\Eloquent\ProductRepository;
use App\Repositories\Eloquent\SaleRepository;
use App\Repositories\Eloquent\StoreRepository;
use App\Services\ConflictResolverService;
use App\Services\LicenseService;
use App\Services\StoreContextService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ── Singletons ────────────────────────────────────────────────────────
        $this->app->singleton(LicenseService::class);
        $this->app->singleton(StoreContextService::class);

        // Conflict resolver reads strategy from config once per request
        $this->app->singleton(ConflictResolverService::class, function () {
            return new ConflictResolverService(
                config('sync.conflict_strategy', 'latest_wins')
            );
        });

        // ── Repository bindings (interface → Eloquent implementation) ─────────
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(SaleRepositoryInterface::class,    SaleRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(StoreRepositoryInterface::class,   StoreRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
    }

    public function boot(): void
    {
        //
    }
}

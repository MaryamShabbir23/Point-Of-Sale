<?php

namespace App\Repositories\Contracts;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Collection;

interface SaleRepositoryInterface
{
    public function allForStore(?int $storeId): Collection;
    public function findById(int $id): ?Sale;
    public function findByUuid(string $uuid): ?Sale;
    public function create(array $data): Sale;
    public function addItem(Sale $sale, array $itemData): void;
    public function todayRevenueForStore(?int $storeId): float;
    public function todayCountForStore(?int $storeId): int;
    public function totalRevenueForStore(?int $storeId): float;
    public function pendingSyncForStore(int $storeId): Collection;
}

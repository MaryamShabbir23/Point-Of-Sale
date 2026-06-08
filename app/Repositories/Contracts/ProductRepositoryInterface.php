<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function allForStore(int $storeId): Collection;
    public function findById(int $id): ?Product;
    public function findByBarcode(string $barcode, ?int $storeId = null): ?Product;
    public function findByUuid(string $uuid): ?Product;
    public function search(string $query, ?int $storeId = null, int $limit = 10): Collection;
    public function create(array $data): Product;
    public function update(Product $product, array $data): Product;
    public function delete(Product $product): bool;
    public function lowStockForStore(int $storeId): Collection;
    public function decrementStock(Product $product, int $quantity): void;
    public function incrementStock(Product $product, int $quantity): void;
    public function pendingSyncForStore(int $storeId): Collection;
}

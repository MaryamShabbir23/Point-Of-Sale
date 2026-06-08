<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function allForStore(int $storeId): Collection
    {
        return Product::where('store_id', $storeId)
            ->with('primaryImage', 'category')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?Product
    {
        return Product::with('images', 'category')->find($id);
    }

    public function findByBarcode(string $barcode, ?int $storeId = null): ?Product
    {
        $query = Product::where('barcode', $barcode)->where('is_active', true);
        if ($storeId) $query->where('store_id', $storeId);
        return $query->first();
    }

    public function findByUuid(string $uuid): ?Product
    {
        return Product::where('uuid', $uuid)->first();
    }

    public function search(string $query, ?int $storeId = null, int $limit = 10): Collection
    {
        return Product::where('is_active', true)
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->where(fn($q) => $q->where('barcode', $query)->orWhere('name', 'like', "%{$query}%"))
            ->orderByRaw('CASE WHEN barcode = ? THEN 0 ELSE 1 END', [$query])
            ->limit($limit)
            ->get(['id', 'uuid', 'name', 'barcode', 'price', 'stock_quantity']);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    public function delete(Product $product): bool
    {
        return (bool) $product->delete();
    }

    public function lowStockForStore(int $storeId): Collection
    {
        return Product::where('store_id', $storeId)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->get();
    }

    public function decrementStock(Product $product, int $quantity): void
    {
        $product->decrement('stock_quantity', $quantity);
    }

    public function incrementStock(Product $product, int $quantity): void
    {
        $product->increment('stock_quantity', $quantity);
    }

    public function pendingSyncForStore(int $storeId): Collection
    {
        return Product::where('store_id', $storeId)
            ->where('sync_status', 'pending')
            ->get();
    }
}

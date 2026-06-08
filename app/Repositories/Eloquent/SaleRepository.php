<?php

namespace App\Repositories\Eloquent;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Repositories\Contracts\SaleRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class SaleRepository implements SaleRepositoryInterface
{
    public function allForStore(?int $storeId): Collection
    {
        $q = Sale::with('cashier', 'customer')->withCount('items')->latest();
        if ($storeId) $q->where('store_id', $storeId);
        return $q->get();
    }

    public function findById(int $id): ?Sale
    {
        return Sale::with(['items', 'cashier', 'customer'])->find($id);
    }

    public function findByUuid(string $uuid): ?Sale
    {
        return Sale::where('uuid', $uuid)->first();
    }

    public function create(array $data): Sale
    {
        return Sale::create($data);
    }

    public function addItem(Sale $sale, array $itemData): void
    {
        SaleItem::create(array_merge($itemData, ['sale_id' => $sale->id]));
    }

    public function todayRevenueForStore(?int $storeId): float
    {
        $q = Sale::whereDate('created_at', Carbon::today());
        if ($storeId) $q->where('store_id', $storeId);
        return (float) $q->sum('total');
    }

    public function todayCountForStore(?int $storeId): int
    {
        $q = Sale::whereDate('created_at', Carbon::today());
        if ($storeId) $q->where('store_id', $storeId);
        return $q->count();
    }

    public function totalRevenueForStore(?int $storeId): float
    {
        $q = Sale::query();
        if ($storeId) $q->where('store_id', $storeId);
        return (float) $q->sum('total');
    }

    public function pendingSyncForStore(int $storeId): Collection
    {
        return Sale::where('store_id', $storeId)->where('sync_status', 'pending')->get();
    }
}

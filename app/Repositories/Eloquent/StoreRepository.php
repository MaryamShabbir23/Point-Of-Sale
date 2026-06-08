<?php

namespace App\Repositories\Eloquent;

use App\Models\Store;
use App\Repositories\Contracts\StoreRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class StoreRepository implements StoreRepositoryInterface
{
    public function all(): Collection
    {
        return Store::orderBy('name')->get();
    }

    public function allActive(): Collection
    {
        return Store::where('is_active', true)->orderBy('name')->get();
    }

    public function findById(int $id): ?Store
    {
        return Store::find($id);
    }

    public function findByUuid(string $uuid): ?Store
    {
        return Store::where('uuid', $uuid)->first();
    }

    public function create(array $data): Store
    {
        return Store::create($data);
    }

    public function update(Store $store, array $data): Store
    {
        $store->update($data);
        return $store->fresh();
    }

    public function delete(Store $store): bool
    {
        return (bool) $store->delete();
    }
}

<?php

namespace App\Repositories\Contracts;

use App\Models\Store;
use Illuminate\Database\Eloquent\Collection;

interface StoreRepositoryInterface
{
    public function all(): Collection;
    public function allActive(): Collection;
    public function findById(int $id): ?Store;
    public function findByUuid(string $uuid): ?Store;
    public function create(array $data): Store;
    public function update(Store $store, array $data): Store;
    public function delete(Store $store): bool;
}

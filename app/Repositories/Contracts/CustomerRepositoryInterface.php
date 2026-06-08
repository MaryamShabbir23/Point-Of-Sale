<?php

namespace App\Repositories\Contracts;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

interface CustomerRepositoryInterface
{
    public function allForStore(int $storeId): Collection;
    public function findById(int $id): ?Customer;
    public function findByUuid(string $uuid): ?Customer;
    public function findByPhone(string $phone, int $storeId): ?Customer;
    public function create(array $data): Customer;
    public function update(Customer $customer, array $data): Customer;
    public function delete(Customer $customer): bool;
    public function pendingSyncForStore(int $storeId): Collection;
}

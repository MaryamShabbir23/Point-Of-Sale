<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function allForStore(int $storeId): Collection
    {
        return Customer::where('store_id', $storeId)->orderBy('name')->get();
    }

    public function findById(int $id): ?Customer
    {
        return Customer::find($id);
    }

    public function findByUuid(string $uuid): ?Customer
    {
        return Customer::where('uuid', $uuid)->first();
    }

    public function findByPhone(string $phone, int $storeId): ?Customer
    {
        return Customer::where('store_id', $storeId)->where('phone', $phone)->first();
    }

    public function create(array $data): Customer
    {
        return Customer::create($data);
    }

    public function update(Customer $customer, array $data): Customer
    {
        $customer->update($data);
        return $customer->fresh();
    }

    public function delete(Customer $customer): bool
    {
        return (bool) $customer->delete();
    }

    public function pendingSyncForStore(int $storeId): Collection
    {
        return Customer::where('store_id', $storeId)->where('sync_status', 'pending')->get();
    }
}

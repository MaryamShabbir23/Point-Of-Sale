<?php

namespace App\Services;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;

class CustomerService
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository,
    ) {}

    public function create(int $storeId, array $data): Customer
    {
        $data['store_id']    = $storeId;
        $data['sync_status'] = 'pending';
        return $this->customerRepository->create($data);
    }

    public function update(Customer $customer, array $data): Customer
    {
        $data['sync_status'] = 'pending';
        return $this->customerRepository->update($customer, $data);
    }

    public function delete(Customer $customer): bool
    {
        return $this->customerRepository->delete($customer);
    }

    public function findOrCreateByPhone(int $storeId, string $phone, string $name = 'Walk-in Customer'): Customer
    {
        return $this->customerRepository->findByPhone($phone, $storeId)
            ?? $this->create($storeId, ['name' => $name, 'phone' => $phone]);
    }
}

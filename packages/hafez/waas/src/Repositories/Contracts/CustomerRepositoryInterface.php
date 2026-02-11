<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface CustomerRepositoryInterface
{
    public function getAllCustomers(Request $request): LengthAwarePaginator;

    public function getCustomerById(string $uuid): ?Customer;

    public function getOrFailCustomerById(string $uuid): Customer;

    public function createCustomer(array $customerData): Customer;

    public function updateCustomer(string $uuid, array $customerData): Customer;

    public function deleteCustomer(string $uuid): void;

    public function getCustomersByUuids(array $uuids): Collection;
}

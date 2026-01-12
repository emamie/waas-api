<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CustomerRepositoryInterface
{
    /**
     * Get all customers paginated
     */
    public function getAllCustomers(Request $request): LengthAwarePaginator;

    /**
     * Get customer by ID
     */
    public function getCustomerById(string $uuid): ?Customer;

    /**
     * Get customer by ID or fail
     */
    public function getOrFailCustomerById(string $uuid): Customer;

    /**
     * Create a new customer
     */
    public function createCustomer(array $customerData): Customer;

    /**
     * Update customer
     */
    public function updateCustomer(string $uuid, array $customerData): Customer;

    /**
     * Delete customer (soft delete)
     */
    public function deleteCustomer(string $uuid): void;

    /**
     * Get customers by UUIDs
     */
    public function getCustomersByUuids(array $uuids): Collection;
}


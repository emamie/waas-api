<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\CustomerAccount;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CustomerAccountRepositoryInterface
{
    /**
     * Get all customer accounts paginated
     */
    public function getAllCustomerAccounts(Request $request): LengthAwarePaginator;

    /**
     * Get customer account by ID
     */
    public function getCustomerAccountById(string $uuid): ?CustomerAccount;

    /**
     * Get customer account by ID or fail
     */
    public function getOrFailCustomerAccountById(string $uuid): CustomerAccount;

    /**
     * Create a new customer account
     */
    public function createCustomerAccount(array $accountData): CustomerAccount;

    /**
     * Update customer account
     */
    public function updateCustomerAccount(string $uuid, array $accountData): CustomerAccount;

    /**
     * Delete customer account (soft delete)
     */
    public function deleteCustomerAccount(string $uuid): void;

    /**
     * Get customer accounts by UUIDs
     */
    public function getCustomerAccountsByUuids(array $uuids): Collection;

    /**
     * Get accounts by customer ID
     */
    public function getAccountsByCustomerId(string $customerId): Collection;
}

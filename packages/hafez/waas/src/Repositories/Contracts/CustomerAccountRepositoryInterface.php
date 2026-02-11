<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\CustomerAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface CustomerAccountRepositoryInterface
{
    public function getAllCustomerAccounts(Request $request): LengthAwarePaginator;

    public function getCustomerAccountById(string $uuid): ?CustomerAccount;

    public function getOrFailCustomerAccountById(string $uuid): CustomerAccount;

    public function createCustomerAccount(array $accountData): CustomerAccount;

    public function updateCustomerAccount(string $uuid, array $accountData): CustomerAccount;

    public function deleteCustomerAccount(string $uuid): void;
}

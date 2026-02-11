<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\CustomerAccount;
use Hafez\Waas\Repositories\Contracts\CustomerAccountRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Exception;

class CustomerAccountRepository implements CustomerAccountRepositoryInterface
{
    public function getAllCustomerAccounts(Request $request): LengthAwarePaginator
    {
        $query = CustomerAccount::query();

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('account_number', 'ILIKE', '%' . $term . '%')
                    ->orWhere('bank_name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('iban', 'ILIKE', '%' . $term . '%')
                    ->orWhere('card_number', 'ILIKE', '%' . $term . '%')
                    ->orWhere('description', 'ILIKE', '%' . $term . '%');
            });
        }

        if ($request->filled('account_type')) {
            $query->where('account_type', $request->account_type);
        }

        if ($request->filled('is_default')) {
            $query->where('is_default', filter_var($request->is_default, FILTER_VALIDATE_BOOLEAN));
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder)->with('customer');

        return $query->paginate($request->get('per_page', 15));
    }

    public function getCustomerAccountById(string $uuid): ?CustomerAccount
    {
        return CustomerAccount::with('customer')->find($uuid);
    }

    public function getOrFailCustomerAccountById(string $uuid): CustomerAccount
    {
        return CustomerAccount::with('customer')->findOrFail($uuid);
    }

    public function createCustomerAccount(array $accountData): CustomerAccount
    {
        if (isset($accountData['is_default']) && $accountData['is_default']) {
            CustomerAccount::where('customer_id', $accountData['customer_id'])
                ->update(['is_default' => false]);
        }
        return CustomerAccount::create($accountData);
    }

    public function updateCustomerAccount(string $uuid, array $accountData): CustomerAccount
    {
        $account = $this->getOrFailCustomerAccountById($uuid);
        if (isset($accountData['is_default']) && $accountData['is_default']) {
            CustomerAccount::where('customer_id', $account->customer_id)
                ->where('id', '!=', $account->id)
                ->update(['is_default' => false]);
        }
        $account->update($accountData);
        return $account->fresh('customer');
    }

    public function deleteCustomerAccount(string $uuid): void
    {
        $account = $this->getOrFailCustomerAccountById($uuid);
        $account->delete();
    }
}

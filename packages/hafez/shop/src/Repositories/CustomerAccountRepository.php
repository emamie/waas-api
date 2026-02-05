<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\CustomerAccount;
use Hafez\Shop\Repositories\Contracts\CustomerAccountRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class CustomerAccountRepository implements CustomerAccountRepositoryInterface
{
    /**
     * Get all customer accounts paginated
     */
    public function getAllCustomerAccounts(Request $request): LengthAwarePaginator
    {
        $query = CustomerAccount::query();

        // Apply customer filter
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Apply search filter
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('account_number', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('bank_name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('iban', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('card_number', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Apply account type filter
        if ($request->filled('account_type')) {
            $query->where('account_type', $request->account_type);
        }

        // Apply bank name filter
        if ($request->filled('bank_name')) {
            $query->where('bank_name', 'ILIKE', '%' . $request->bank_name . '%');
        }

        // Apply default filter
        if ($request->filled('is_default')) {
            $query->where('is_default', filter_var($request->is_default, FILTER_VALIDATE_BOOLEAN));
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Include relationships
        $query->with(['customer']);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get customer account by ID
     */
    public function getCustomerAccountById(string $uuid): ?CustomerAccount
    {
        return CustomerAccount::with(['customer'])->find($uuid);
    }

    /**
     * Get customer account by ID or fail
     */
    public function getOrFailCustomerAccountById(string $uuid): CustomerAccount
    {
        return CustomerAccount::with(['customer'])->findOrFail($uuid);
    }

    /**
     * Create a new customer account
     */
    public function createCustomerAccount(array $accountData): CustomerAccount
    {
        DB::beginTransaction();

        try {
            // If setting as default, unset other defaults for the same customer
            if (isset($accountData['is_default']) && $accountData['is_default']) {
                CustomerAccount::where('customer_id', $accountData['customer_id'])
                    ->update(['is_default' => false]);
            }

            $account = CustomerAccount::create($accountData);
            DB::commit();
            return $account->fresh(['customer']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update customer account
     */
    public function updateCustomerAccount(string $uuid, array $accountData): CustomerAccount
    {
        DB::beginTransaction();

        try {
            $account = $this->getOrFailCustomerAccountById($uuid);

            // If setting as default, unset other defaults for the same customer
            if (isset($accountData['is_default']) && $accountData['is_default']) {
                CustomerAccount::where('customer_id', $account->customer_id)
                    ->where('id', '!=', $account->id)
                    ->update(['is_default' => false]);
            }

            $account->update($accountData);
            DB::commit();
            return $account->fresh(['customer']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete customer account (soft delete)
     */
    public function deleteCustomerAccount(string $uuid): void
    {
        $account = $this->getOrFailCustomerAccountById($uuid);
        $account->delete();
    }

    /**
     * Get customer accounts by UUIDs
     */
    public function getCustomerAccountsByUuids(array $uuids): Collection
    {
        return CustomerAccount::with(['customer'])
            ->whereIn('id', $uuids)
            ->get();
    }

    /**
     * Get accounts by customer ID
     */
    public function getAccountsByCustomerId(string $customerId): Collection
    {
        return CustomerAccount::with(['customer'])
            ->where('customer_id', $customerId)
            ->get();
    }
}

<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Customer;
use Hafez\Waas\Repositories\Contracts\CustomerRepositoryInterface;
use Hafez\Waas\Enums\CustomerTypeEnum;
use Hafez\Waas\Enums\CustomerStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class CustomerRepository implements CustomerRepositoryInterface
{
    /**
     * Get all customers paginated
     */
    public function getAllCustomers(Request $request): LengthAwarePaginator
    {
        $query = Customer::query();

        // Apply filters
        if ($request->filled('type')) {
            $typeValue = (int) $request->type;
            $type = CustomerTypeEnum::coerce($typeValue);
            if ($type) {
                $query->where('type', $type->value);
            }
        }

        if ($request->filled('status')) {
            $statusValue = (int) $request->status;
            $status = CustomerStatusEnum::coerce($statusValue);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('display_name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('firstname', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('lastname', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('business_name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('mobile', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('email', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('national_code', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        if ($request->filled('national_code')) {
            $query->where('national_code', $request->national_code);
        }

        if ($request->filled('mobile')) {
            $query->where('mobile', 'ILIKE', '%' . $request->mobile . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'ILIKE', '%' . $request->email . '%');
        }

        if ($request->filled('province_id')) {
            $query->where('province_id', (int) $request->province_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', (int) $request->city_id);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Include relationships
        $query->with(['province', 'city', 'tags', 'accounts']);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get customer by ID
     */
    public function getCustomerById(string $uuid): ?Customer
    {
        return Customer::with(['province', 'city', 'tags', 'accounts'])->find($uuid);
    }

    /**
     * Get customer by ID or fail
     */
    public function getOrFailCustomerById(string $uuid): Customer
    {
        return Customer::with(['province', 'city', 'tags', 'accounts'])->findOrFail($uuid);
    }

    /**
     * Create a new customer
     */
    public function createCustomer(array $customerData): Customer
    {
        DB::beginTransaction();

        try {
            // Extract tags if present
            $tags = $customerData['tags'] ?? [];
            unset($customerData['tags']);

            // Extract accounts if present
            $accounts = $customerData['accounts'] ?? [];
            unset($customerData['accounts']);

            $customer = Customer::create($customerData);

            // Attach tags
            if (!empty($tags)) {
                $customer->tags()->sync($tags);
            }

            // Create accounts
            if (!empty($accounts)) {
                foreach ($accounts as $accountData) {
                    $customer->accounts()->create($accountData);
                }
            }

            DB::commit();
            return $customer->fresh(['province', 'city', 'tags', 'accounts']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update customer
     */
    public function updateCustomer(string $uuid, array $customerData): Customer
    {
        DB::beginTransaction();

        try {
            $customer = $this->getOrFailCustomerById($uuid);

            // Extract tags if present
            $tags = $customerData['tags'] ?? null;
            if (isset($customerData['tags'])) {
                unset($customerData['tags']);
            }

            // Extract accounts if present
            $accounts = $customerData['accounts'] ?? null;
            if (isset($customerData['accounts'])) {
                unset($customerData['accounts']);
            }

            // Remove password from update if not provided (to avoid clearing it)
            if (!isset($customerData['password'])) {
                unset($customerData['password']);
            }

            $customer->update($customerData);

            // Sync tags if provided
            if ($tags !== null) {
                $customer->tags()->sync($tags);
            }

            // Update or create accounts if provided
            if ($accounts !== null) {
                // Delete existing accounts and create new ones
                $customer->accounts()->delete();
                foreach ($accounts as $accountData) {
                    $customer->accounts()->create($accountData);
                }
            }

            DB::commit();
            return $customer->fresh(['province', 'city', 'tags', 'accounts']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete customer (soft delete)
     */
    public function deleteCustomer(string $uuid): void
    {
        $customer = $this->getOrFailCustomerById($uuid);
        $customer->delete();
    }

    /**
     * Get customers by UUIDs
     */
    public function getCustomersByUuids(array $uuids): Collection
    {
        return Customer::with(['province', 'city', 'tags', 'accounts'])
            ->whereIn('id', $uuids)
            ->get();
    }
}


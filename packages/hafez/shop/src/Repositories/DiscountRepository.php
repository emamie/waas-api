<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Discount;
use Hafez\Shop\Repositories\Contracts\DiscountRepositoryInterface;
use Hafez\Shop\Enums\DiscountTypeEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class DiscountRepository implements DiscountRepositoryInterface
{
    /**
     * Get all discounts paginated
     */
    public function getAllDiscounts(Request $request): LengthAwarePaginator
    {
        $query = Discount::query();

        // Apply filters
        if ($request->filled('type')) {
            $typeValue = $request->type;
            $type = DiscountTypeEnum::coerce($typeValue);
            if ($type) {
                $query->where('type', $type->value);
            }
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get discount by ID
     */
    public function getDiscountById(string $uuid): ?Discount
    {
        return Discount::find($uuid);
    }

    /**
     * Get discount by ID or fail
     */
    public function getOrFailDiscountById(string $uuid): Discount
    {
        return Discount::findOrFail($uuid);
    }

    /**
     * Create a new discount
     */
    public function createDiscount(array $discountData): Discount
    {
        DB::beginTransaction();

        try {
            $discount = Discount::create($discountData);

            DB::commit();
            return $discount->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update discount
     */
    public function updateDiscount(string $uuid, array $discountData): Discount
    {
        DB::beginTransaction();

        try {
            $discount = $this->getOrFailDiscountById($uuid);
            $discount->update($discountData);

            DB::commit();
            return $discount->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete discount (soft delete)
     */
    public function deleteDiscount(string $uuid): void
    {
        $discount = $this->getOrFailDiscountById($uuid);
        $discount->delete();
    }
}

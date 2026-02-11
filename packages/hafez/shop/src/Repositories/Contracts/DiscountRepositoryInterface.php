<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DiscountRepositoryInterface
{
    /**
     * Get all discounts paginated
     */
    public function getAllDiscounts(Request $request): LengthAwarePaginator;

    /**
     * Get discount by ID
     */
    public function getDiscountById(string $uuid): ?Discount;

    /**
     * Get discount by ID or fail
     */
    public function getOrFailDiscountById(string $uuid): Discount;

    /**
     * Create a new discount
     */
    public function createDiscount(array $discountData): Discount;

    /**
     * Update discount
     */
    public function updateDiscount(string $uuid, array $discountData): Discount;

    /**
     * Delete discount (soft delete)
     */
    public function deleteDiscount(string $uuid): void;
}

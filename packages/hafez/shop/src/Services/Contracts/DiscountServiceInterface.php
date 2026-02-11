<?php

namespace Hafez\Shop\Services\Contracts;

use Hafez\Shop\Models\Discount;
use Illuminate\Support\Collection;

interface DiscountServiceInterface
{
    /**
     * Calculate discount amount for a given order total
     */
    public function calculateDiscount(Discount $discount, float $orderTotal): float;

    /**
     * Check if discount is applicable
     */
    public function isApplicable(Discount $discount, float $orderTotal, ?Collection $items = null): bool;

    /**
     * Get active discounts for a given date
     */
    public function getActiveDiscounts(\DateTime $date = null): Collection;
}

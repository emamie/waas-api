<?php

namespace Hafez\Shop\Services;

use Hafez\Shop\Models\Discount;
use Hafez\Shop\Services\Contracts\DiscountServiceInterface;
use Hafez\Shop\Enums\DiscountTypeEnum;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class DiscountService implements DiscountServiceInterface
{
    /**
     * Calculate discount amount for a given order total
     */
    public function calculateDiscount(Discount $discount, float $orderTotal): float
    {
        // Check if discount is applicable
        if (!$this->isApplicable($discount, $orderTotal)) {
            return 0;
        }

        $discountAmount = 0;

        if ($discount->type->value === DiscountTypeEnum::Percentage->value) {
            // Percentage discount
            $discountAmount = ($orderTotal * $discount->value) / 100;
            
            // Apply max discount amount if set
            if ($discount->max_discount_amount && $discountAmount > $discount->max_discount_amount) {
                $discountAmount = $discount->max_discount_amount;
            }
        } else {
            // Fixed discount
            $discountAmount = $discount->value;
        }

        return round($discountAmount, 2);
    }

    /**
     * Check if discount is applicable
     */
    public function isApplicable(Discount $discount, float $orderTotal, ?Collection $items = null): bool
    {
        // Check if discount is active
        if (!$discount->is_active) {
            return false;
        }

        // Check date range
        $now = Carbon::now();
        if ($discount->start_date && $now->lt($discount->start_date)) {
            return false;
        }
        if ($discount->end_date && $now->gt($discount->end_date)) {
            return false;
        }

        // Check usage limit
        if ($discount->usage_limit && $discount->usage_count >= $discount->usage_limit) {
            return false;
        }

        // Check min purchase amount
        if ($discount->min_purchase_amount && $orderTotal < $discount->min_purchase_amount) {
            return false;
        }

        // TODO: Check applicable_to and applicable_items if items are provided
        // This would require checking if items match the discount criteria

        return true;
    }

    /**
     * Get active discounts for a given date
     */
    public function getActiveDiscounts(\DateTime $date = null): Collection
    {
        $date = $date ? Carbon::instance($date) : Carbon::now();

        return Discount::where('is_active', true)
            ->where('start_date', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $date);
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                      ->orWhereRaw('usage_count < usage_limit');
            })
            ->get();
    }
}

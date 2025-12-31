<?php

if (!function_exists('trader_format_amount')) {
    /**
     * Format trade amount with currency symbol
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    function trader_format_amount(float $amount, string $currency = 'USD'): string
    {
        return number_format($amount, 2) . ' ' . $currency;
    }
}

if (!function_exists('trader_calculate_total')) {
    /**
     * Calculate total amount for a trade
     *
     * @param float $quantity
     * @param float $price
     * @param float $fee
     * @return float
     */
    function trader_calculate_total(float $quantity, float $price, float $fee = 0): float
    {
        return ($quantity * $price) + $fee;
    }
}


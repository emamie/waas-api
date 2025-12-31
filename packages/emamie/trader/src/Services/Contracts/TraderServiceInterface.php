<?php

namespace Emamie\Trader\Services\Contracts;

use Emamie\Trader\Models\Trade;
use Illuminate\Http\Request;

interface TraderServiceInterface
{
    /**
     * Get all trades
     */
    public function getAllTrades(Request $request): array;

    /**
     * Get trade by ID
     */
    public function getTradeById(string $uuid): Trade;

    /**
     * Create a new trade
     */
    public function createTrade(array $tradeData): Trade;

    /**
     * Update trade
     */
    public function updateTrade(string $uuid, array $tradeData): Trade;

    /**
     * Delete trade
     */
    public function deleteTrade(string $uuid): void;

    /**
     * Calculate trade total amount
     */
    public function calculateTotalAmount(float $quantity, float $price, float $fee = 0): float;
}


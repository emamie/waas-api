<?php

namespace Emamie\Trader\Repositories\Contracts;

use Emamie\Trader\Models\Trade;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface TraderRepositoryInterface
{
    /**
     * Get all trades paginated
     */
    public function getAllTradesPaginated(Request $request): LengthAwarePaginator;

    /**
     * Get trade by ID
     */
    public function getTradeById(string $uuid): ?Trade;

    /**
     * Get trade by ID or fail
     */
    public function getOrFailTradeById(string $uuid): Trade;

    /**
     * Get trades by user ID
     */
    public function getTradesByUserId(string $userId): Collection;

    /**
     * Create a new trade
     */
    public function createTrade(array $tradeData): Trade;

    /**
     * Update trade
     */
    public function updateTrade(string $uuid, array $tradeData): Trade;

    /**
     * Delete trade (soft delete)
     */
    public function deleteTrade(string $uuid): void;
}


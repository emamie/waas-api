<?php

namespace Emamie\Trader\Services;

use Emamie\Trader\Models\Trade;
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;
use Emamie\Trader\Services\Contracts\TraderServiceInterface;
use Illuminate\Http\Request;

class TraderService implements TraderServiceInterface
{
    public function __construct(
        private readonly TraderRepositoryInterface $traderRepository
    ) {
    }

    /**
     * Get all trades
     */
    public function getAllTrades(Request $request): array
    {
        $trades = $this->traderRepository->getAllTradesPaginated($request);

        return [
            'data' => $trades->items(),
            'pagination' => [
                'current_page' => $trades->currentPage(),
                'last_page' => $trades->lastPage(),
                'per_page' => $trades->perPage(),
                'total' => $trades->total(),
            ],
        ];
    }

    /**
     * Get trade by ID
     */
    public function getTradeById(string $uuid): Trade
    {
        return $this->traderRepository->getOrFailTradeById($uuid);
    }

    /**
     * Create a new trade
     */
    public function createTrade(array $tradeData): Trade
    {
        // Automatically set site_id from request if not provided
        if (!isset($tradeData['site_id'])) {
            $siteId = request()->attributes->get('trader_site_id');
            if ($siteId) {
                $tradeData['site_id'] = $siteId;
            }
        }

        // Calculate total amount if not provided
        if (!isset($tradeData['total_amount'])) {
            $quantity = $tradeData['quantity'] ?? 0;
            $price = $tradeData['price'] ?? 0;
            $fee = $tradeData['fee'] ?? 0;
            $tradeData['total_amount'] = $this->calculateTotalAmount($quantity, $price, $fee);
        }

        return $this->traderRepository->createTrade($tradeData);
    }

    /**
     * Update trade
     */
    public function updateTrade(string $uuid, array $tradeData): Trade
    {
        // Recalculate total amount if quantity or price changed
        if (isset($tradeData['quantity']) || isset($tradeData['price'])) {
            $trade = $this->traderRepository->getTradeById($uuid);
            $quantity = $tradeData['quantity'] ?? $trade->quantity;
            $price = $tradeData['price'] ?? $trade->price;
            $fee = $tradeData['fee'] ?? $trade->fee ?? 0;
            $tradeData['total_amount'] = $this->calculateTotalAmount($quantity, $price, $fee);
        }

        return $this->traderRepository->updateTrade($uuid, $tradeData);
    }

    /**
     * Delete trade
     */
    public function deleteTrade(string $uuid): void
    {
        $this->traderRepository->deleteTrade($uuid);
    }

    /**
     * Calculate trade total amount
     */
    public function calculateTotalAmount(float $quantity, float $price, float $fee = 0): float
    {
        return ($quantity * $price) + $fee;
    }
}


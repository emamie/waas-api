<?php

namespace Emamie\Trader\Repositories;

use Emamie\Trader\Models\Trade;
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class TraderRepository implements TraderRepositoryInterface
{
    /**
     * Get all trades paginated
     */
    public function getAllTradesPaginated(Request $request): LengthAwarePaginator
    {
        $query = Trade::query();

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('symbol')) {
            $query->where('symbol', 'LIKE', '%' . $request->symbol . '%');
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', config('trader.pagination.per_page', 15));

        return $query->paginate($perPage);
    }

    /**
     * Get trade by ID
     */
    public function getTradeById(string $uuid): ?Trade
    {
        return Trade::find($uuid);
    }

    /**
     * Get trade by ID or fail
     */
    public function getOrFailTradeById(string $uuid): Trade
    {
        return Trade::findOrFail($uuid);
    }

    /**
     * Get trades by user ID
     */
    public function getTradesByUserId(string $userId): Collection
    {
        return Trade::where('user_id', $userId)->get();
    }

    /**
     * Create a new trade
     */
    public function createTrade(array $tradeData): Trade
    {
        DB::beginTransaction();

        try {
            $trade = Trade::create($tradeData);
            DB::commit();
            return $trade;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update trade
     */
    public function updateTrade(string $uuid, array $tradeData): Trade
    {
        DB::beginTransaction();

        try {
            $trade = $this->getOrFailTradeById($uuid);
            $trade->update($tradeData);
            DB::commit();
            return $trade->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete trade (soft delete)
     */
    public function deleteTrade(string $uuid): void
    {
        $trade = $this->getOrFailTradeById($uuid);
        $trade->delete();
    }
}


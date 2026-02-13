<?php

namespace Emamie\Trader\Repositories;

use Emamie\Trader\Models\SiteFund;
use Emamie\Trader\Repositories\Contracts\SiteFundRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SiteFundRepository implements SiteFundRepositoryInterface
{
    /**
     * Get all site funds paginated
     */
    public function getAllSiteFundsPaginated(Request $request): LengthAwarePaginator
    {
        $query = SiteFund::query();

        // Apply filters
        if ($request->has('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('etf_id')) {
            $query->where('etf_id', $request->etf_id);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'display_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', config('trader.pagination.per_page', 15));

        return $query->paginate($perPage);
    }

    /**
     * Get site fund by ID
     */
    public function getSiteFundById(string $uuid): ?SiteFund
    {
        return SiteFund::find($uuid);
    }

    /**
     * Get site fund by ID or fail
     */
    public function getOrFailSiteFundById(string $uuid): SiteFund
    {
        return SiteFund::findOrFail($uuid);
    }

    /**
     * Get site funds by site ID
     */
    public function getSiteFundsBySiteId(string $siteId): Collection
    {
        return SiteFund::where('site_id', $siteId)
            ->orderBy('display_order', 'asc')
            ->get();
    }

    /**
     * Count site funds by site ID
     */
    public function countSiteFundsBySiteId(string $siteId): int
    {
        return SiteFund::where('site_id', $siteId)->count();
    }

    /**
     * Create a new site fund
     */
    public function createSiteFund(array $siteFundData): SiteFund
    {
        DB::beginTransaction();

        try {
            $siteFund = SiteFund::create($siteFundData);
            DB::commit();
            return $siteFund;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update site fund
     */
    public function updateSiteFund(string $uuid, array $siteFundData): SiteFund
    {
        DB::beginTransaction();

        try {
            $siteFund = $this->getOrFailSiteFundById($uuid);
            $siteFund->update($siteFundData);
            DB::commit();
            return $siteFund->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete site fund (soft delete)
     */
    public function deleteSiteFund(string $uuid): void
    {
        $siteFund = $this->getOrFailSiteFundById($uuid);
        $siteFund->delete();
    }

    /**
     * Reorder site funds by updating display_order based on the given order of IDs.
     * Uses a single batch update to avoid unique constraint violations during reorder.
     */
    public function reorderSiteFunds(array $orderedIds): void
    {
        if (empty($orderedIds)) {
            return;
        }

        DB::beginTransaction();

        try {
            $connection = SiteFund::query()->getConnection();
            $cases = [];
            $bindings = [];

            foreach ($orderedIds as $position => $uuid) {
                $displayOrder = $position + 1;
                $cases[] = 'WHEN id = ?::uuid THEN ?::smallint';
                $bindings[] = $uuid;
                $bindings[] = $displayOrder;
            }

            $bindings[] = now();
            $idsPlaceholder = implode(',', array_fill(0, count($orderedIds), '?'));
            $bindings = array_merge($bindings, $orderedIds);

            $sql = 'UPDATE trader_site_funds SET display_order = CASE ' . implode(' ', $cases)
                . " END, updated_at = ? WHERE id IN ({$idsPlaceholder})";

            $connection->update($sql, $bindings);

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }
}

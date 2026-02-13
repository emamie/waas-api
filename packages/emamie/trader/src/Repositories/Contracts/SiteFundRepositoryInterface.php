<?php

namespace Emamie\Trader\Repositories\Contracts;

use Emamie\Trader\Models\SiteFund;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface SiteFundRepositoryInterface
{
    /**
     * Get all site funds paginated
     */
    public function getAllSiteFundsPaginated(Request $request): LengthAwarePaginator;

    /**
     * Get site fund by ID
     */
    public function getSiteFundById(string $uuid): ?SiteFund;

    /**
     * Get site fund by ID or fail
     */
    public function getOrFailSiteFundById(string $uuid): SiteFund;

    /**
     * Get site funds by site ID
     */
    public function getSiteFundsBySiteId(string $siteId): Collection;

    /**
     * Count site funds by site ID
     */
    public function countSiteFundsBySiteId(string $siteId): int;

    /**
     * Create a new site fund
     */
    public function createSiteFund(array $siteFundData): SiteFund;

    /**
     * Update site fund
     */
    public function updateSiteFund(string $uuid, array $siteFundData): SiteFund;

    /**
     * Delete site fund (soft delete)
     */
    public function deleteSiteFund(string $uuid): void;

    /**
     * Reorder site funds by updating display_order based on the given order of IDs
     *
     * @param  array<string>  $orderedIds  Array of fund UUIDs in desired order
     */
    public function reorderSiteFunds(array $orderedIds): void;
}

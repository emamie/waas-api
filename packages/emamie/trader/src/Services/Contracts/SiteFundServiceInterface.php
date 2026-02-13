<?php

namespace Emamie\Trader\Services\Contracts;

use Emamie\Trader\Models\SiteFund;
use Illuminate\Http\Request;

interface SiteFundServiceInterface
{
    /**
     * Get all site funds
     */
    public function getAllSiteFunds(Request $request): array;

    /**
     * Get site fund by ID
     */
    public function getSiteFundById(string $uuid): SiteFund;

    /**
     * Create a new site fund
     */
    public function createSiteFund(array $siteFundData): SiteFund;

    /**
     * Update site fund
     */
    public function updateSiteFund(string $uuid, array $siteFundData): SiteFund;

    /**
     * Delete site fund
     */
    public function deleteSiteFund(string $uuid): void;

    /**
     * Validate ETF ID exists in API
     */
    public function validateEtfId(int $etfId, string $pricing = 'TMN'): bool;

    /**
     * Check if site can add more funds (max 4)
     */
    public function canAddMoreFunds(string $siteId): bool;

    /**
     * Reorder site funds. Validates all funds belong to the site.
     *
     * @param  array<string>  $orderedIds  Array of fund UUIDs in desired order
     */
    public function reorderSiteFunds(array $orderedIds): array;
}

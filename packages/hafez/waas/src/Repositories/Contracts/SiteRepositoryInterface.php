<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SiteRepositoryInterface
{
    /**
     * Get all sites paginated
     */
    public function getAllSites(Request $request): LengthAwarePaginator;

    /**
     * Get site by ID
     */
    public function getSiteById(string $uuid): ?Site;

    /**
     * Get site by ID or fail
     */
    public function getOrFailSiteById(string $uuid): Site;

    /**
     * Create a new site
     */
    public function createSite(array $siteData): Site;

    /**
     * Update site
     */
    public function updateSite(string $uuid, array $siteData): Site;

    /**
     * Delete site (soft delete)
     */
    public function deleteSite(string $uuid): void;

    /**
     * Get sites by UUIDs
     */
    public function getSitesByUuids(array $uuids): Collection;

    /**
     * Get sites by customer ID
     */
    public function getSitesByCustomerId(string $customerId): Collection;
}

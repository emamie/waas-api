<?php

namespace Emamie\Trader\Repositories\Contracts;

use Emamie\Trader\Models\Site;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface SiteRepositoryInterface
{
    /**
     * Get all sites paginated
     */
    public function getAllSitesPaginated(Request $request): LengthAwarePaginator;

    /**
     * Get site by ID
     */
    public function getSiteById(string $uuid): ?Site;

    /**
     * Get site by ID or fail
     */
    public function getOrFailSiteById(string $uuid): Site;

    /**
     * Get site by domain
     */
    public function getSiteByDomain(string $domain): ?Site;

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
}

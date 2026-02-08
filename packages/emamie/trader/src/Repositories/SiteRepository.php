<?php

namespace Emamie\Trader\Repositories;

use Emamie\Trader\Models\Site;
use Emamie\Trader\Repositories\Contracts\SiteRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SiteRepository implements SiteRepositoryInterface
{
    /**
     * Get all sites paginated
     */
    public function getAllSitesPaginated(Request $request): LengthAwarePaginator
    {
        $query = Site::query();

        // Apply filters
        if ($request->has('domain')) {
            $query->where('domain', 'LIKE', '%' . $request->domain . '%');
        }

        if ($request->has('site_title')) {
            $query->where('site_title', 'LIKE', '%' . $request->site_title . '%');
        }

        if ($request->has('admin_mobile')) {
            $query->where('admin_mobile', 'LIKE', '%' . $request->admin_mobile . '%');
        }

        if ($request->has('is_main_domain')) {
            $query->where('is_main_domain', $request->boolean('is_main_domain'));
        }

        if ($request->has('owner_id')) {
            $query->where('owner_id', $request->owner_id);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', config('trader.pagination.per_page', 15));

        return $query->paginate($perPage);
    }

    /**
     * Get site by ID
     */
    public function getSiteById(string $uuid): ?Site
    {
        return Site::find($uuid);
    }

    /**
     * Get site by ID or fail
     */
    public function getOrFailSiteById(string $uuid): Site
    {
        return Site::findOrFail($uuid);
    }

    /**
     * Get site by domain
     */
    public function getSiteByDomain(string $domain): ?Site
    {
        return Site::where('domain', $domain)->first();
    }

    /**
     * Create a new site
     */
    public function createSite(array $siteData): Site
    {
        DB::beginTransaction();

        try {
            $site = Site::create($siteData);
            DB::commit();
            return $site;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update site
     */
    public function updateSite(string $uuid, array $siteData): Site
    {
        DB::beginTransaction();

        try {
            $site = $this->getOrFailSiteById($uuid);
            $site->update($siteData);
            DB::commit();
            return $site->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete site (soft delete)
     */
    public function deleteSite(string $uuid): void
    {
        $site = $this->getOrFailSiteById($uuid);
        $site->delete();
    }
}

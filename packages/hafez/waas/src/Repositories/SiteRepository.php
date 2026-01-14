<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Site;
use Hafez\Waas\Repositories\Contracts\SiteRepositoryInterface;
use Hafez\Waas\Enums\SiteStatusEnum;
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
    public function getAllSites(Request $request): LengthAwarePaginator
    {
        $query = Site::with(['customer', 'subscription']);

        // Apply filters
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $statusValue = (int) $request->status;
            $status = SiteStatusEnum::coerce($statusValue);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('title', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('site_title', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('subdomain', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('domain', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        if ($request->filled('subdomain')) {
            $query->where('subdomain', 'ILIKE', '%' . $request->subdomain . '%');
        }

        if ($request->filled('domain')) {
            $query->where('domain', 'ILIKE', '%' . $request->domain . '%');
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get site by ID
     */
    public function getSiteById(string $uuid): ?Site
    {
        return Site::with(['customer', 'subscription'])->find($uuid);
    }

    /**
     * Get site by ID or fail
     */
    public function getOrFailSiteById(string $uuid): Site
    {
        return Site::with(['customer', 'subscription'])->findOrFail($uuid);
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
            return $site->fresh(['customer', 'subscription']);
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
            return $site->fresh(['customer', 'subscription']);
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

    /**
     * Get sites by UUIDs
     */
    public function getSitesByUuids(array $uuids): Collection
    {
        return Site::whereIn('id', $uuids)->get();
    }

    /**
     * Get sites by customer ID
     */
    public function getSitesByCustomerId(string $customerId): Collection
    {
        return Site::where('customer_id', $customerId)->get();
    }
}

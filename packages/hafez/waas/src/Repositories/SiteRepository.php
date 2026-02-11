<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Site;
use Hafez\Waas\Repositories\Contracts\SiteRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class SiteRepository implements SiteRepositoryInterface
{
    public function getAllSites(Request $request): LengthAwarePaginator
    {
        $query = Site::query();
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        return $query->paginate($request->get('per_page', 15));
    }

    public function getOrFailSiteById(string $uuid): Site
    {
        return Site::findOrFail($uuid);
    }

    public function createSite(array $data): Site
    {
        return Site::create($data);
    }

    public function updateSite(string $uuid, array $data): Site
    {
        $site = $this->getOrFailSiteById($uuid);
        $site->update($data);
        return $site->fresh();
    }

    public function deleteSite(string $uuid): void
    {
        $this->getOrFailSiteById($uuid)->delete();
    }
}

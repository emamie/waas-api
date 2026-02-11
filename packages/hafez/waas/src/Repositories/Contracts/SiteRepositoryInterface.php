<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Site;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface SiteRepositoryInterface
{
    public function getAllSites(Request $request): LengthAwarePaginator;

    public function getOrFailSiteById(string $uuid): Site;

    public function createSite(array $data): Site;

    public function updateSite(string $uuid, array $data): Site;

    public function deleteSite(string $uuid): void;
}

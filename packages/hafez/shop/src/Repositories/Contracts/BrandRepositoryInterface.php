<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BrandRepositoryInterface
{
    public function getAllBrands(Request $request): LengthAwarePaginator;

    public function getBrandById(string $uuid): ?Brand;

    public function getOrFailBrandById(string $uuid): Brand;

    public function createBrand(array $data): Brand;

    public function updateBrand(string $uuid, array $data): Brand;

    public function deleteBrand(string $uuid): void;
}

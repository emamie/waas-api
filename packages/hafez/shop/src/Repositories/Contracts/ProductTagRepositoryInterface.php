<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\ProductTag;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductTagRepositoryInterface
{
    public function getAllProductTags(Request $request): LengthAwarePaginator;

    public function getProductTagById(string $uuid): ?ProductTag;

    public function getOrFailProductTagById(string $uuid): ProductTag;

    public function createProductTag(array $data): ProductTag;

    public function updateProductTag(string $uuid, array $data): ProductTag;

    public function deleteProductTag(string $uuid): void;
}

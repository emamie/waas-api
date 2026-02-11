<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    public function getAllCategories(Request $request): LengthAwarePaginator;

    public function getCategoryById(string $uuid): ?Category;

    public function getOrFailCategoryById(string $uuid): Category;

    public function createCategory(array $data): Category;

    public function updateCategory(string $uuid, array $data): Category;

    public function deleteCategory(string $uuid): void;
}

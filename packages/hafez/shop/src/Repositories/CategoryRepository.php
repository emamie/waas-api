<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Category;
use Hafez\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAllCategories(Request $request): LengthAwarePaginator
    {
        $query = Category::query()->with('parent');

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('description', 'ILIKE', '%' . $term . '%');
            });
        }

        if ($request->filled('parent_id')) {
            if ($request->parent_id === 'null' || $request->parent_id === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 15));
    }

    public function getCategoryById(string $uuid): ?Category
    {
        return Category::with('parent')->find($uuid);
    }

    public function getOrFailCategoryById(string $uuid): Category
    {
        return Category::with('parent')->findOrFail($uuid);
    }

    public function createCategory(array $data): Category
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return Category::create($data);
    }

    public function updateCategory(string $uuid, array $data): Category
    {
        $category = $this->getOrFailCategoryById($uuid);
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $category->update($data);
        return $category->fresh();
    }

    public function deleteCategory(string $uuid): void
    {
        $category = $this->getOrFailCategoryById($uuid);
        $category->delete();
    }
}

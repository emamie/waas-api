<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\ProductTag;
use Hafez\Shop\Repositories\Contracts\ProductTagRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductTagRepository implements ProductTagRepositoryInterface
{
    public function getAllProductTags(Request $request): LengthAwarePaginator
    {
        $query = ProductTag::query();

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('slug', 'ILIKE', '%' . $term . '%');
            });
        }

        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 15));
    }

    public function getProductTagById(string $uuid): ?ProductTag
    {
        return ProductTag::find($uuid);
    }

    public function getOrFailProductTagById(string $uuid): ProductTag
    {
        return ProductTag::findOrFail($uuid);
    }

    public function createProductTag(array $data): ProductTag
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return ProductTag::create($data);
    }

    public function updateProductTag(string $uuid, array $data): ProductTag
    {
        $tag = $this->getOrFailProductTagById($uuid);
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $tag->update($data);
        return $tag->fresh();
    }

    public function deleteProductTag(string $uuid): void
    {
        $tag = $this->getOrFailProductTagById($uuid);
        $tag->delete();
    }
}

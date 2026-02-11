<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Brand;
use Hafez\Shop\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandRepository implements BrandRepositoryInterface
{
    public function getAllBrands(Request $request): LengthAwarePaginator
    {
        $query = Brand::query();

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('description', 'ILIKE', '%' . $term . '%');
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 15));
    }

    public function getBrandById(string $uuid): ?Brand
    {
        return Brand::find($uuid);
    }

    public function getOrFailBrandById(string $uuid): Brand
    {
        return Brand::findOrFail($uuid);
    }

    public function createBrand(array $data): Brand
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return Brand::create($data);
    }

    public function updateBrand(string $uuid, array $data): Brand
    {
        $brand = $this->getOrFailBrandById($uuid);
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $brand->update($data);
        return $brand->fresh();
    }

    public function deleteBrand(string $uuid): void
    {
        $brand = $this->getOrFailBrandById($uuid);
        $brand->delete();
    }
}

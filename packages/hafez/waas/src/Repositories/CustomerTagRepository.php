<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\CustomerTag;
use Hafez\Waas\Repositories\Contracts\CustomerTagRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerTagRepository implements CustomerTagRepositoryInterface
{
    public function getAllCustomerTags(Request $request): LengthAwarePaginator
    {
        $query = CustomerTag::query();

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('slug', 'ILIKE', '%' . $term . '%')
                    ->orWhere('description', 'ILIKE', '%' . $term . '%');
            });
        }

        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder)->with('customers');

        return $query->paginate($request->get('per_page', 15));
    }

    public function getCustomerTagById(string $uuid): ?CustomerTag
    {
        return CustomerTag::with('customers')->find($uuid);
    }

    public function getOrFailCustomerTagById(string $uuid): CustomerTag
    {
        return CustomerTag::with('customers')->findOrFail($uuid);
    }

    public function createCustomerTag(array $tagData): CustomerTag
    {
        if (empty($tagData['slug']) && !empty($tagData['name'])) {
            $tagData['slug'] = Str::slug($tagData['name']);
        }
        return CustomerTag::create($tagData);
    }

    public function updateCustomerTag(string $uuid, array $tagData): CustomerTag
    {
        $tag = $this->getOrFailCustomerTagById($uuid);
        if (isset($tagData['name']) && empty($tagData['slug'])) {
            $tagData['slug'] = Str::slug($tagData['name']);
        }
        $tag->update($tagData);
        return $tag->fresh('customers');
    }

    public function deleteCustomerTag(string $uuid): void
    {
        $tag = $this->getOrFailCustomerTagById($uuid);
        $tag->delete();
    }
}

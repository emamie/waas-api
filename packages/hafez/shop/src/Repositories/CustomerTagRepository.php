<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\CustomerTag;
use Hafez\Shop\Repositories\Contracts\CustomerTagRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class CustomerTagRepository implements CustomerTagRepositoryInterface
{
    /**
     * Get all customer tags paginated
     */
    public function getAllCustomerTags(Request $request): LengthAwarePaginator
    {
        $query = CustomerTag::query();

        // Apply search filter
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('slug', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Apply color filter
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Include relationships
        $query->with(['customers']);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get customer tag by ID
     */
    public function getCustomerTagById(string $uuid): ?CustomerTag
    {
        return CustomerTag::with(['customers'])->find($uuid);
    }

    /**
     * Get customer tag by ID or fail
     */
    public function getOrFailCustomerTagById(string $uuid): CustomerTag
    {
        return CustomerTag::with(['customers'])->findOrFail($uuid);
    }

    /**
     * Create a new customer tag
     */
    public function createCustomerTag(array $tagData): CustomerTag
    {
        DB::beginTransaction();

        try {
            $tag = CustomerTag::create($tagData);
            DB::commit();
            return $tag->fresh(['customers']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update customer tag
     */
    public function updateCustomerTag(string $uuid, array $tagData): CustomerTag
    {
        DB::beginTransaction();

        try {
            $tag = $this->getOrFailCustomerTagById($uuid);
            $tag->update($tagData);
            DB::commit();
            return $tag->fresh(['customers']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete customer tag (soft delete)
     */
    public function deleteCustomerTag(string $uuid): void
    {
        $tag = $this->getOrFailCustomerTagById($uuid);
        $tag->delete();
    }

    /**
     * Get customer tags by UUIDs
     */
    public function getCustomerTagsByUuids(array $uuids): Collection
    {
        return CustomerTag::with(['customers'])
            ->whereIn('id', $uuids)
            ->get();
    }
}

<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\CustomerTag;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CustomerTagRepositoryInterface
{
    /**
     * Get all customer tags paginated
     */
    public function getAllCustomerTags(Request $request): LengthAwarePaginator;

    /**
     * Get customer tag by ID
     */
    public function getCustomerTagById(string $uuid): ?CustomerTag;

    /**
     * Get customer tag by ID or fail
     */
    public function getOrFailCustomerTagById(string $uuid): CustomerTag;

    /**
     * Create a new customer tag
     */
    public function createCustomerTag(array $tagData): CustomerTag;

    /**
     * Update customer tag
     */
    public function updateCustomerTag(string $uuid, array $tagData): CustomerTag;

    /**
     * Delete customer tag (soft delete)
     */
    public function deleteCustomerTag(string $uuid): void;

    /**
     * Get customer tags by UUIDs
     */
    public function getCustomerTagsByUuids(array $uuids): Collection;
}

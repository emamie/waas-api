<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\CustomerTag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface CustomerTagRepositoryInterface
{
    public function getAllCustomerTags(Request $request): LengthAwarePaginator;

    public function getCustomerTagById(string $uuid): ?CustomerTag;

    public function getOrFailCustomerTagById(string $uuid): CustomerTag;

    public function createCustomerTag(array $tagData): CustomerTag;

    public function updateCustomerTag(string $uuid, array $tagData): CustomerTag;

    public function deleteCustomerTag(string $uuid): void;
}

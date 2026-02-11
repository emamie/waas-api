<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StaffRepositoryInterface
{
    public function getAllStaff(Request $request): LengthAwarePaginator;

    public function getStaffById(string $uuid): ?Staff;

    public function getOrFailStaffById(string $uuid): Staff;

    public function createStaff(array $data): Staff;

    public function updateStaff(string $uuid, array $data): Staff;

    public function deleteStaff(string $uuid): void;
}

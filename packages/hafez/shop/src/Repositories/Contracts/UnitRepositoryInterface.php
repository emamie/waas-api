<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UnitRepositoryInterface
{
    public function getAllUnits(Request $request): LengthAwarePaginator;

    public function getUnitById(string $uuid): ?Unit;

    public function getOrFailUnitById(string $uuid): Unit;

    public function createUnit(array $data): Unit;

    public function updateUnit(string $uuid, array $data): Unit;

    public function deleteUnit(string $uuid): void;
}

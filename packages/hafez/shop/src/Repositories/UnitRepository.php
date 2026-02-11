<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Unit;
use Hafez\Shop\Repositories\Contracts\UnitRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class UnitRepository implements UnitRepositoryInterface
{
    public function getAllUnits(Request $request): LengthAwarePaginator
    {
        $query = Unit::query();

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('symbol', 'ILIKE', '%' . $term . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 15));
    }

    public function getUnitById(string $uuid): ?Unit
    {
        return Unit::find($uuid);
    }

    public function getOrFailUnitById(string $uuid): Unit
    {
        return Unit::findOrFail($uuid);
    }

    public function createUnit(array $data): Unit
    {
        return Unit::create($data);
    }

    public function updateUnit(string $uuid, array $data): Unit
    {
        $unit = $this->getOrFailUnitById($uuid);
        $unit->update($data);
        return $unit->fresh();
    }

    public function deleteUnit(string $uuid): void
    {
        $unit = $this->getOrFailUnitById($uuid);
        $unit->delete();
    }
}

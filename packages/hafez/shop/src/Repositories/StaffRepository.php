<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Staff;
use Hafez\Shop\Repositories\Contracts\StaffRepositoryInterface;
use Hafez\Shop\Enums\StaffStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class StaffRepository implements StaffRepositoryInterface
{
    public function getAllStaff(Request $request): LengthAwarePaginator
    {
        $query = Staff::query()->with('role');
        if ($request->filled('status')) {
            $s = StaffStatusEnum::coerce($request->status);
            if ($s) {
                $query->where('status', $s->value);
            }
        }
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('last_name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('email', 'ILIKE', '%' . $term . '%');
            });
        }
        $query->orderBy($request->get('sort_by', 'created_at'), $request->get('sort_order', 'desc'));
        return $query->paginate($request->get('per_page', 15));
    }

    public function getStaffById(string $uuid): ?Staff
    {
        return Staff::with('role')->find($uuid);
    }

    public function getOrFailStaffById(string $uuid): Staff
    {
        return Staff::with('role')->findOrFail($uuid);
    }

    public function createStaff(array $data): Staff
    {
        return Staff::create($data);
    }

    public function updateStaff(string $uuid, array $data): Staff
    {
        $staff = $this->getOrFailStaffById($uuid);
        $staff->update($data);
        return $staff->fresh();
    }

    public function deleteStaff(string $uuid): void
    {
        $this->getOrFailStaffById($uuid)->delete();
    }
}

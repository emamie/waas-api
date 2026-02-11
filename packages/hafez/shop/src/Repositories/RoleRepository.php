<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Role;
use Hafez\Shop\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class RoleRepository implements RoleRepositoryInterface
{
    public function getAllRoles(Request $request): LengthAwarePaginator
    {
        $query = Role::query();
        if ($request->filled('search')) {
            $query->where('name', 'ILIKE', '%' . $request->search . '%')
                ->orWhere('display_name', 'ILIKE', '%' . $request->search . '%');
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }
        $query->orderBy($request->get('sort_by', 'name'), $request->get('sort_order', 'asc'));
        return $query->paginate($request->get('per_page', 15));
    }

    public function getRoleById(string $uuid): ?Role
    {
        return Role::find($uuid);
    }

    public function getOrFailRoleById(string $uuid): Role
    {
        return Role::findOrFail($uuid);
    }

    public function createRole(array $data): Role
    {
        return Role::create($data);
    }

    public function updateRole(string $uuid, array $data): Role
    {
        $role = $this->getOrFailRoleById($uuid);
        $role->update($data);
        return $role->fresh();
    }

    public function deleteRole(string $uuid): void
    {
        $this->getOrFailRoleById($uuid)->delete();
    }
}

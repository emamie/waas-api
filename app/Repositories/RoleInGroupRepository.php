<?php

namespace App\Repositories;

use App\Models\RoleInGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\RoleInGroupRepositoryInterface;

readonly class RoleInGroupRepository implements RoleInGroupRepositoryInterface {

    public function getAllRoles(Request $request): Collection {
        return RoleInGroup::query()
            ->filterSort($request)
            ->defaultOrder()
            ->get();
    }

    public function getAllActiveRoles(Request $request): Collection {
        return RoleInGroup::query()
            ->filterSort($request)
            ->active()
            ->defaultOrder()
            ->get();
    }

    public function getRoleById(int $role_id): ?RoleInGroup {
        return RoleInGroup::find($role_id);
    }

    public function getOrFailRoleById(int $role_id): RoleInGroup {
        return RoleInGroup::findOrFail($role_id);
    }

    public function getActiveRoleById(int $role_id): ?RoleInGroup {
        return RoleInGroup::active()->where('id', $role_id)->first();
    }

    public function getOrFailActiveRoleById(int $role_id): RoleInGroup {
        return RoleInGroup::active()->where('id', $role_id)->firstOrFail();
    }

    public function createRole(array $role_info): RoleInGroup {
        return RoleInGroup::create($role_info);
    }

    public function updateRole(int $role_id, array $role_info): RoleInGroup {
        $role = $this->getOrFailRoleById($role_id);
        $role->update($role_info);
        return $role;
    }

    public function deleteRole(int $role_id): void {
        $role = $this->getOrFailRoleById($role_id);
        $role->delete();
    }
}

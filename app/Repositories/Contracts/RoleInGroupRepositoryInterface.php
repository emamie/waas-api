<?php

namespace App\Repositories\Contracts;

use App\Models\RoleInGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

interface RoleInGroupRepositoryInterface {

    public function getAllRoles(Request $request): Collection;
    public function getAllActiveRoles(Request $request): Collection;
    public function getRoleById(int $role_id): ?RoleInGroup;
    public function getOrFailRoleById(int $role_id): RoleInGroup;
    public function getActiveRoleById(int $role_id): ?RoleInGroup;
    public function getOrFailActiveRoleById(int $role_id): RoleInGroup;
    public function createRole(array $role_info): RoleInGroup;
    public function updateRole(int $role_id, array $role_info): RoleInGroup;
    public function deleteRole(int $role_id): void;

}

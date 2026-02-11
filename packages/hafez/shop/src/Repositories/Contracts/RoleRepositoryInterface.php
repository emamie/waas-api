<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RoleRepositoryInterface
{
    public function getAllRoles(Request $request): LengthAwarePaginator;

    public function getRoleById(string $uuid): ?Role;

    public function getOrFailRoleById(string $uuid): Role;

    public function createRole(array $data): Role;

    public function updateRole(string $uuid, array $data): Role;

    public function deleteRole(string $uuid): void;
}

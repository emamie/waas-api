<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\Request;

interface AdminAdminRoleRepositoryInterface {
    public function getAllAdminAdminRoles(Request $request, string $admin_id);
    public function getOrFailAdminAdminRoleById(string $admin_admin_role_id, string $admin_id);
    public function createAdminAdminRole(array $data, string $admin_id);
    public function updateAdminAdminRole(string $admin_admin_role_id, array $data, string $admin_id);
    public function deleteAdminAdminRole(string $admin_admin_role_id, string $admin_id);
    public function getAdminsByRoleUuid(string $role_uuid);
}
<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\Request;

interface AdminRoleRepositoryInterface {
    public function getAllAdminRoles(Request $request, string $service_id);
    public function getOrFailAdminRoleById(string $admin_role_id, string $service_id);
    public function createAdminRole(array $data, string $service_id);
    public function updateAdminRole(string $admin_role_id, array $data, string $service_id);
    public function deleteAdminRole(string $admin_role_id, string $service_id);
    public function getAdminRolesByServiceSlug(string $service_slug);
}
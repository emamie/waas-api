<?php

namespace App\Repositories;

use App\Models\AdminAdminRole;
use App\Repositories\Contracts\AdminAdminRoleRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminAdminRoleRepository implements AdminAdminRoleRepositoryInterface {

    public function getAllAdminAdminRoles(Request $request, string $admin_id) {
        $query = AdminAdminRole::with(['adminRole', 'department'])->where('admin_id', $admin_id);

        if ($request->has('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailAdminAdminRoleById(string $admin_admin_role_id, string $admin_id) {
        return AdminAdminRole::with(['adminRole', 'department'])->where('admin_id', $admin_id)->findOrFail($admin_admin_role_id);
    }

    public function createAdminAdminRole(array $data, string $admin_id) {
        $data['id'] = (string) Str::uuid();
        $data['admin_id'] = $admin_id;
        return AdminAdminRole::create($data);
    }

    public function updateAdminAdminRole(string $admin_admin_role_id, array $data, string $admin_id) {
        $adminAdminRole = AdminAdminRole::where('admin_id', $admin_id)->findOrFail($admin_admin_role_id);
        $adminAdminRole->update($data);
        return $adminAdminRole;
    }

    public function deleteAdminAdminRole(string $admin_admin_role_id, string $admin_id) {
        $adminAdminRole = AdminAdminRole::where('admin_id', $admin_id)->findOrFail($admin_admin_role_id);
        $adminAdminRole->delete();
    }

    public function getAdminsByRoleUuid(string $role_uuid) {
        return AdminAdminRole::with(['admin:id,firstname,lastname'])
            ->where('admin_role_id', $role_uuid)
            ->get()
            ->pluck('admin')
            ->filter()
            ->unique('id')
            ->values();
    }
}
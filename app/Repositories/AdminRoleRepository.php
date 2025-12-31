<?php

namespace App\Repositories;

use App\Models\AdminRole;
use App\Repositories\Contracts\AdminRoleRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminRoleRepository implements AdminRoleRepositoryInterface {

    public function getAllAdminRoles(Request $request, string $service_id) {
        $query = AdminRole::with('service')->where('service_id', $service_id);

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailAdminRoleById(string $admin_role_id, string $service_id) {
        return AdminRole::with('service')->where('service_id', $service_id)->findOrFail($admin_role_id);
    }

    public function createAdminRole(array $data, string $service_id) {
        $data['id'] = (string) Str::uuid();
        $data['service_id'] = $service_id;
        return AdminRole::create($data);
    }

    public function updateAdminRole(string $admin_role_id, array $data, string $service_id) {
        $adminRole = AdminRole::where('service_id', $service_id)->findOrFail($admin_role_id);
        $adminRole->update($data);
        return $adminRole;
    }

    public function deleteAdminRole(string $admin_role_id, string $service_id) {
        $adminRole = AdminRole::where('service_id', $service_id)->findOrFail($admin_role_id);
        $adminRole->delete();
    }

    public function getAdminRolesByServiceSlug(string $service_slug) {
        return AdminRole::with('service')
            ->whereHas('service', function ($query) use ($service_slug) {
                $query->where('slug', $service_slug);
            })
            ->get();
    }
}
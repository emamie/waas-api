<?php

namespace App\Repositories;

use App\Models\ServiceSuperAdmin;
use App\Repositories\Contracts\ServiceSuperAdminRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceSuperAdminRepository implements ServiceSuperAdminRepositoryInterface {

    public function getAllServiceSuperAdmins(Request $request) {
        $query = ServiceSuperAdmin::with(['admin', 'service', 'channel']);

        if ($request->has('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailServiceSuperAdminById(string $super_admin_id) {
        return ServiceSuperAdmin::with(['admin', 'service', 'channel'])->findOrFail($super_admin_id);
    }

    public function createServiceSuperAdmin(array $data) {
        $data['id'] = (string) Str::uuid();
        return ServiceSuperAdmin::create($data);
    }

    public function updateServiceSuperAdmin(string $super_admin_id, array $data) {
        $serviceSuperAdmin = ServiceSuperAdmin::findOrFail($super_admin_id);
        $serviceSuperAdmin->update($data);
        return $serviceSuperAdmin;
    }

    public function deleteServiceSuperAdmin(string $super_admin_id) {
        $serviceSuperAdmin = ServiceSuperAdmin::findOrFail($super_admin_id);
        $serviceSuperAdmin->delete();
    }
}
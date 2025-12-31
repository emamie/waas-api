<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\Request;

interface ServiceSuperAdminRepositoryInterface {
    public function getAllServiceSuperAdmins(Request $request);
    public function getOrFailServiceSuperAdminById(string $super_admin_id);
    public function createServiceSuperAdmin(array $data);
    public function updateServiceSuperAdmin(string $super_admin_id, array $data);
    public function deleteServiceSuperAdmin(string $super_admin_id);
}
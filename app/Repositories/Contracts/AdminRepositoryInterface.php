<?php

namespace App\Repositories\Contracts;

use App\Models\Admin;
use Illuminate\Http\Request;


interface AdminRepositoryInterface
{
    /**
     * متدی برای ذخیره اطلاعات لاگ ورود ادمین
     *
     * @param array $data
     * @return Admin
     */
    public function upsertAdmin(array $data);
    public function findAdminById(string $id);
    public function getAllAdmins(Request $request);
    public function getOrFailAdminById(string $admin_id);
    public function createAdmin(array $data);
    public function updateAdmin(string $admin_id, array $data);
    public function deleteAdmin(string $admin_id);
    public function getAdminsByUuids(array $uuids);
    public function getAdminCanSsoLogin(string $username);
    public function getAdminCanOtpLogin(string $mobile);
    public function getAdminRoles(string $admin_id);
}

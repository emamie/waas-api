<?php

namespace App\Repositories;

use App\Models\Admin;
use App\Repositories\Contracts\AdminRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminRepository implements AdminRepositoryInterface
{
    /**
     * متدی برای ذخیره اطلاعات لاگ ورود ادمین
     *
     * @param array $data
     * @return Admin
     */
    public function upsertAdmin(array $data)
    {
        return Admin::updateOrCreate(
            ['username' => $data['username']], // شرایط جستجو برای رکورد
            $data // داده‌هایی که باید به‌روزرسانی یا ایجاد شوند
        );
    }

    public function findAdminById(string $id)
    {
        return Admin::where('id', $id)->firstOrFail();
    }

    public function getAllAdmins(Request $request) {
        $query = Admin::query();

        if ($request->has('search')) {
            $query->where('username', 'like', '%' . $request->search . '%')
                  ->orWhere('firstname', 'like', '%' . $request->search . '%')
                  ->orWhere('lastname', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailAdminById(string $admin_id) {
        return Admin::findOrFail($admin_id);
    }

    public function createAdmin(array $data) {
        $data['id'] = (string) Str::uuid();
        return Admin::create($data);
    }

    public function updateAdmin(string $admin_id, array $data) {
        $admin = Admin::findOrFail($admin_id);
        $admin->update($data);
        return $admin;
    }

    public function deleteAdmin(string $admin_id) {
        $admin = Admin::findOrFail($admin_id);
        $admin->delete();
    }

    public function getAdminsByUuids(array $uuids) {
        return Admin::whereIn('id', $uuids)->get();
    }

    public function getAdminCanSsoLogin(string $username) {
        return Admin::where('username', $username)
        ->where('user_type', 'admin')        
        ->where('is_active', true)
        ->where('can_login_with_sso', true)
                ->first();
    }

    public function getAdminCanOtpLogin(string $mobile) {
        if (empty($mobile)) {
            return null;
        }
        return Admin::where('mobile', $mobile)
                ->where('user_type', 'admin')
                ->where('is_active', true)
                ->where('can_login_with_mobile', true)
                ->first();
    }

    public function getAdminRoles(string $admin_id) {
        // Get admin roles through the admin_admin_role pivot table
        $roles = \DB::table('admin_admin_role as aar')
            ->join('admin_roles as ar', 'aar.admin_role_id', '=', 'ar.id')
            ->join('services as s', 'ar.service_id', '=', 's.id')
            ->where('aar.admin_id', $admin_id)
            ->select([
                'ar.id',
                'ar.title',
                'ar.description',
                'ar.permissions',
                's.id as service_id',
                's.title as service_title',
                's.slug as service_slug',
                's.description as service_description'
            ])
            ->get();

        // Group roles by service and remove service object from each role
        $groupedRoles = $roles->groupBy('service_id')->map(function ($serviceRoles, $serviceId) {
            $firstRole = $serviceRoles->first();
            $service = [
                'id' => $firstRole->service_id,
                'title' => $firstRole->service_title,
                'slug' => $firstRole->service_slug,
                'description' => $firstRole->service_description,
            ];

            $roles = $serviceRoles->map(function ($role) {
                // Parse permissions JSON if it exists
                $permissions = $role->permissions ? json_decode($role->permissions, true) : [];
                
                return [
                    'id' => $role->id,
                    'title' => $role->title,
                    'description' => $role->description,
                    'permissions' => $permissions,
                ];
            });

            return array_merge($service, ['roles' => $roles]);
        });

        return $groupedRoles->values();
    }
}

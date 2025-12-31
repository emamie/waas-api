<?php

namespace Database\Seeders;

use App\Models\AdminRole;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceAdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $AdminRoles = [
            [
                'role_title' => 'User Manager Role',
                'service_slug' => 'user',
                'permissions' => ['user-perm' => 'User Permission',],
            ],
            [
                'role_title' => 'Content Manager Role',
                'service_slug' => 'cms',
                'permissions' => ['cms-perm' => 'cms Permission',],
            ],
            [
                'role_title' => 'Point Manager Role',
                'service_slug' => 'point',
                'permissions' => ['point-perm' => 'point Permission',],
            ],
            [
                'role_title' => 'Competition Manager Role',
                'service_slug' => 'compet',
                'permissions' => ['competition-perm' => 'competition Permission',],
            ],
            [
                'role_title' => 'Ziarat Manager Role',
                'service_slug' => 'ziarat',
                'permissions' => ['ziarat-perm' => 'ziarat Permission',],
            ],
            [
                'role_title' => 'Notification Manager Role',
                'service_slug' => 'notif',
                'permissions' => ['notification-perm' => 'notification Permission',],
            ],
        ];
        echo "AdminRoles: " . AdminRole::count() . "\n";
        if (AdminRole::count() === 0) {

            foreach ($AdminRoles as $AdminRole) {
                $service = Service::where('slug', $AdminRole['service_slug'])->first();
                if(empty($service)) continue;
                AdminRole::create([
                    'id' => Str::uuid(),
                    'service_id' => $service->id,
                    'title' => $AdminRole['role_title'],
                    'permissions' => $AdminRole['permissions'],
                ]);
                echo "Inserted AdminRole: " . $AdminRole['role_title'] . "\n";
            }

        }
    }
}

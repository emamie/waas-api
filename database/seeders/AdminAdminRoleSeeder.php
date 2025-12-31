<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\AdminAdminRole;
use App\Models\AdminRole;
use App\Models\Channel;
use App\Models\Department;
use App\Models\Service;
use App\Models\ServiceSuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminAdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $adminadminroles = [
            [
                'username' => '0946116105',
                'service_slug' => 'point',
                'channel_slug' => 'ziarat',
            ],
            [
                'username' => '0921288875',
                'service_slug' => 'point',
                'channel_slug' => 'ziarat',
            ],
            [
                'username' => '0945859155',
                'service_slug' => 'point',
                'channel_slug' => 'ziarat',
            ],
            [
                'username' => '0946116105',
                'service_slug' => 'compet',
                'channel_slug' => 'noorolhoda',
            ],
            [
                'username' => '0921288875',
                'service_slug' => 'compet',
                'channel_slug' => 'noorolhoda',
            ],
            [
                'username' => '0945859155',
                'service_slug' => 'compet',
                'channel_slug' => 'noorolhoda',
            ],
        ];
        echo "AdminAdminRole: " . AdminAdminRole::count() . "\n";
        if (AdminAdminRole::count() === 0) {
            
            foreach ($adminadminroles as $adminadminrole) {

                $channel = Channel::where('slug', $adminadminrole['channel_slug'])->first();
                if(empty($channel)) continue;

                $department = Department::where('channel_id', $channel->id)->first();
                if(empty($department)) continue;

                $service = Service::where('slug', $adminadminrole['service_slug'])->first();
                if(empty($service)) continue;

                $adminrole = AdminRole::where('service_id', $service->id)->first();
                if(empty($adminrole)) continue;

                $admin = Admin::where('username', $adminadminrole['username'])->first();
                if(empty($admin)) continue;

                AdminAdminRole::create([
                    'id' => Str::uuid(),
                    'admin_id' => $admin->id,
                    'department_id' => $department->id,
                    'admin_role_id' => $adminrole->id,
                    'language_code' => 'fa',
                ]);
                echo "Inserted adminadminrole: " . $adminadminrole['username'] . " > " . $department['title'] . " > ". $adminrole['title'] . "\n";
            }

        }
    }
}

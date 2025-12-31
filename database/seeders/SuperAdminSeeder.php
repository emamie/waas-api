<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Channel;
use App\Models\Department;
use App\Models\Service;
use App\Models\ServiceSuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $superadmins = [
            [
                'description' => 'Super Admin User Service on Ziarat App : 0946116105',
                'username' => '0946116105',
                'service_slug' => 'user',
                'channel_slug' => 'ziarat',
            ],
            [
                'description' => 'Super Admin User Service on Ziarat App : 0921288875',
                'username' => '0921288875',
                'service_slug' => 'user',
                'channel_slug' => 'ziarat',
            ],
            [
                'description' => 'Super Admin User Service on Ziarat App : 0945859155',
                'username' => '0945859155',
                'service_slug' => 'user',
                'channel_slug' => 'ziarat',
            ],
            [
                'description' => 'Super Admin User Service on Noorolhoda App : 0946116105',
                'username' => '0946116105',
                'service_slug' => 'user',
                'channel_slug' => 'noorolhoda',
            ],
            [
                'description' => 'Super Admin User Service on Noorolhoda App : 0921288875',
                'username' => '0921288875',
                'service_slug' => 'user',
                'channel_slug' => 'noorolhoda',
            ],
            [
                'description' => 'Super Admin User Service on Noorolhoda App : 0945859155',
                'username' => '0945859155',
                'service_slug' => 'user',
                'channel_slug' => 'noorolhoda',
            ],
            [
                'description' => 'Super Admin User Service on Nasimrezvan App : 0946116105',
                'username' => '0946116105',
                'service_slug' => 'user',
                'channel_slug' => 'nasimrezvan',
            ],
            [
                'description' => 'Super Admin User Service on Nasimrezvan App : 0921288875',
                'username' => '0921288875',
                'service_slug' => 'user',
                'channel_slug' => 'nasimrezvan',
            ],
            [
                'description' => 'Super Admin User Service on Nasimrezvan App : 0945859155',
                'username' => '0945859155',
                'service_slug' => 'user',
                'channel_slug' => 'nasimrezvan',
            ],
            [
                'description' => 'Super Admin Ziarat Service on Ziarat App : 0946116105',
                'username' => '0946116105',
                'service_slug' => 'ziarat',
                'channel_slug' => 'ziarat',
            ],
            [
                'description' => 'Super Admin Ziarat Service on Ziarat App : 0921288875',
                'username' => '0921288875',
                'service_slug' => 'ziarat',
                'channel_slug' => 'ziarat',
            ],
            [
                'description' => 'Super Admin Ziarat Service on Ziarat App : 0945859155',
                'username' => '0945859155',
                'service_slug' => 'ziarat',
                'channel_slug' => 'ziarat',
            ],
        ];
        echo "ServiceSuperAdmin: " . ServiceSuperAdmin::count() . "\n";
        if (ServiceSuperAdmin::count() === 0) {
            
            foreach ($superadmins as $superadmin) {

                $channel = Channel::where('slug', $superadmin['channel_slug'])->first();
                if(empty($channel)) continue;

                $service = Service::where('slug', $superadmin['service_slug'])->first();
                if(empty($service)) continue;

                $admin = Admin::where('username', $superadmin['username'])->first();
                if(empty($admin)) continue;

                ServiceSuperAdmin::create([
                    'id' => Str::uuid(),
                    'description' => $superadmin['description'],
                    'admin_id' => $admin->id,
                    'channel_id' => $channel->id,
                    'service_id' => $service->id,
                ]);
                echo "Inserted superadmin: " . $superadmin['username'] . " > " . $superadmin['service_slug'] . " > ". $superadmin['channel_slug'] . "\n";
            }

        }
    }
}

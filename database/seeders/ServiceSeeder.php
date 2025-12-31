<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $services = [
            [
                'title' => 'User Service',
                'slug' => 'user',
                'permissions' => ['user-perm' => 'User Permission',],
            ],
            [
                'title' => 'Content Service',
                'slug' => 'cms',
                'permissions' => ['cms-perm' => 'cms Permission',],
            ],
            [
                'title' => 'Point Service',
                'slug' => 'point',
                'permissions' => ['point-perm' => 'point Permission',],
            ],
            [
                'title' => 'Competition Service',
                'slug' => 'compet',
                'permissions' => ['competition-perm' => 'competition Permission',],
            ],
            [
                'title' => 'Ziarat Service',
                'slug' => 'ziarat',
                'permissions' => ['ziarat-perm' => 'ziarat Permission',],
            ],
            [
                'title' => 'Notification Service',
                'slug' => 'notif',
                'permissions' => ['notification-perm' => 'notification Permission',],
            ],
        ];
        echo "Services: " . Service::count() . "\n";
        if (Service::count() === 0) {

            foreach ($services as $service) {
                Service::create([
                    'id' => Str::uuid(),
                    'title' => $service['title'],
                    'slug' => $service['slug'],
                    'permissions' => $service['permissions'],
                ]);
                echo "Inserted service: " . $service['title'] . "\n";
            }

        }
    }
}

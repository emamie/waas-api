<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            StaticsSeeder::class,
            AdminSeeder::class,
            ServiceSeeder::class,
            ServiceAdminRoleSeeder::class,
            ChannelSeeder::class,
            ChannelDepartmentSeeder::class,
            SuperAdminSeeder::class,
            AdminAdminRoleSeeder::class,
        ]);
    }
}

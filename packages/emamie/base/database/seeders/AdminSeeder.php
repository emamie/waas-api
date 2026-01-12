<?php

namespace Emamie\Base\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'firstname' => 'Hassan',
                'lastname' => 'Emamie',
                'username' => '0946116105',
            ],
            [
                'firstname' => 'Amin',
                'lastname' => 'Amanpoor',
                'username' => '0945859155',
            ],
            [
                'firstname' => 'Hossein',
                'lastname' => 'Mosalli',
                'username' => '0921288875',
            ],
            [
                'firstname' => 'Sadegh',
                'lastname' => 'Mohammadnia',
                'username' => '0921526563',
            ],
            [
                'firstname' => 'Mohammad',
                'lastname' => 'Yeghaneh',
                'username' => '0922623619',
            ],
            [
                'firstname' => 'Mahdi',
                'lastname' => 'Akbari',
                'username' => '0923448012',
            ],
            [
                'firstname' => 'Abdollah',
                'lastname' => 'Mahmoudzade',
                'username' => '5229882409',
            ],
        ];

        $count = DB::table('admins')->count();
        echo "Admins: {$count}\n";

        if ($count === 0) {
            foreach ($admins as $admin) {
                DB::table('admins')->insert([
                    'id' => Str::uuid(),
                    'firstname' => $admin['firstname'],
                    'lastname' => $admin['lastname'],
                    'username' => $admin['username'],
                    'can_login_with_mobile' => true,
                    'can_login_with_username' => true,
                    'can_login_with_sso' => true,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                echo "Inserted admin: {$admin['username']}\n";
            }
        }
    }
}

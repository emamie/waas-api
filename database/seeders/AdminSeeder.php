<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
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
        echo "Admins: " . Admin::count() . "\n";
        if (Admin::count() === 0) {

            foreach ($admins as $admin) {
                Admin::create([
                    'id' => Str::uuid(),
                    'firstname' => $admin['firstname'],
                    'lastname' => $admin['lastname'],
                    'username' => $admin['username'],
                    'can_login_with_mobile' => 1,
                    'can_login_with_username' => 1,
                    'can_login_with_sso' => 1,
                    'is_active' => 1,
                ]);
                echo "Inserted admin: " . $admin['username'] . "\n";
            }

        }
    }
}

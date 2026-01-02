<?php

namespace Emamie\Trader\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Emamie\Trader\Models\Site;

class SiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ownerId = Str::uuid()->toString();

        $sites = [
            [
                'domain' => 'localhost:8000',
                'site_title' => 'سفید',
                'logo' => 'sites/logo-main.png',
                'primary_color' => '#FFFFFF',
                'secondary_color' => '#F3F4F6',
                'whatsapp_number' => '989123456789',
                'admin_mobile' => '09123456789',
                'is_main_domain' => true,
                'owner_id' => $ownerId,
            ],
            [
                'domain' => 'ws.terapack.ir',
                'site_title' => 'ترا تریدر',
                'logo' => 'sites/logo-admin3.svg',
                'primary_color' => '#10B981',
                'secondary_color' => '#D1FAE5',
                'whatsapp_number' => '989305022468',
                'admin_mobile' => '09305022468',
                'is_main_domain' => false,
                'owner_id' => $ownerId,
            ],
            [
                'domain' => 'localhost:8001',
                'site_title' => 'زرین ترید',
                'logo' => 'sites/logo-admin1.svg',
                'primary_color' => '#FF6B9D',
                'secondary_color' => '#E0F2FE',
                'whatsapp_number' => '989123456790',
                'admin_mobile' => '09123456790',
                'is_main_domain' => false,
                'owner_id' => $ownerId,
            ],
            [
                'domain' => 'localhost:8002',
                'site_title' => 'آلفا ترید',
                'logo' => 'sites/logo-admin2.svg',
                'primary_color' => '#1E40AF',
                'secondary_color' => '#D1FAE5',
                'whatsapp_number' => '989123456791',
                'admin_mobile' => '09123456791',
                'is_main_domain' => false,
                'owner_id' => $ownerId,
            ],
        ];

        foreach ($sites as $siteData) {
            Site::updateOrCreate(
                ['domain' => $siteData['domain']],
                $siteData
            );
        }
    }
}


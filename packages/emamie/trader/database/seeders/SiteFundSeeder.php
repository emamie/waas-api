<?php

namespace Emamie\Trader\Database\Seeders;

use Illuminate\Database\Seeder;
use Emamie\Trader\Models\Site;
use Emamie\Trader\Models\SiteFund;

class SiteFundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first site for seeding
        $site = Site::first();

        if (!$site) {
            $this->command->warn('No sites found. Please run SiteSeeder first.');
            return;
        }

        $siteFunds = [
            [
                'site_id' => $site->id,
                'etf_id' => 2, // MOJ
                'title' => 'گنجینه تتر',
                'type' => 1, // Tether
                'status' => 1, // Active
                'display_order' => 1,
            ],
            [
                'site_id' => $site->id,
                'etf_id' => 4, // ZEN
                'title' => 'گنجینه گلد',
                'type' => 2, // Gold
                'status' => 1, // Active
                'display_order' => 2,
            ],
            [
                'site_id' => $site->id,
                'etf_id' => 6, // SET
                'title' => 'گنجینه بیت کوین',
                'type' => 3, // Bitcoin
                'status' => 1, // Active
                'display_order' => 3,
            ],
        ];

        foreach ($siteFunds as $siteFundData) {
            SiteFund::updateOrCreate(
                [
                    'site_id' => $siteFundData['site_id'],
                    'display_order' => $siteFundData['display_order'],
                ],
                $siteFundData
            );
        }

        $this->command->info('Site funds seeded successfully.');
    }
}

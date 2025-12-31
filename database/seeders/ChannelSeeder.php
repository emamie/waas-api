<?php

namespace Database\Seeders;

use App\Models\Channel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $channels = [
            [
                'title' => 'Ziarat App',
                'slug' => 'ziarat',
            ],
            [
                'title' => 'Nasimrezvan App',
                'slug' => 'nasimrezvan',
            ],
            [
                'title' => 'Noorolhoda App',
                'slug' => 'noorolhoda'
            ],
        ];
        echo "Channels: " . Channel::count() . "\n";
        if (Channel::count() === 0) {

            foreach ($channels as $channel) {
                Channel::create([
                    'id' => Str::uuid(),
                    'title' => $channel['title'],
                    'slug' => $channel['slug'],
                ]);
                echo "Inserted channel: " . $channel['title'] . "\n";
            }

        }
    }
}

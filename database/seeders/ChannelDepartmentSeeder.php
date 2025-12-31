<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChannelDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $departments = [
            [
                'department_title' => 'Ziarat Department 1',
                'channel_slug' => 'ziarat',
            ],
            [
                'department_title' => 'Nasimrezvan Department 1',
                'channel_slug' => 'nasimrezvan',
            ],
            [
                'department_title' => 'Noorolhoda Department 1',
                'channel_slug' => 'noorolhoda'
            ],
        ];
        echo "Departments: " . Department::count() . "\n";
        if (Department::count() === 0) {
            
            foreach ($departments as $department) {

                $channel = Channel::where('slug', $department['channel_slug'])->first();
                if(empty($channel)) continue;

                Department::create([
                    'id' => Str::uuid(),
                    'title' => $department['department_title'],
                    'channel_id' => $channel->id,
                ]);
                echo "Inserted department: " . $department['department_title'] . "\n";
            }

        }
    }
}

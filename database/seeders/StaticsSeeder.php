<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaticsSeeder extends Seeder {

    public function run() {

        DB::disableQueryLog();

        require_once base_path('database/data/provinces.php');
        require_once base_path('database/data/cities.php');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DB::table('cities')->truncate();
        DB::table('provinces')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        foreach ($provinces as $province) {
            DB::table('provinces')->insert([
                'id' => $province['id'],
                'title' => $province['title'],
            ]);

            // Debugging statement
            echo "Inserted province: " . $province['title'] . "\n";
        }

        foreach ($cities as $city) {
            DB::table('cities')->insert([
                'id' => $city['id'],
                'title' => $city['title'],
                'province_id' => $city['province_id'],
                'county_id' => $city['county_id'],
            ]);

            // Debugging statement
            echo "Inserted city: " . $city['title'] . "\n";
        }

        DB::enableQueryLog();
    }
}

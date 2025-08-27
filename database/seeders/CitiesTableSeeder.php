<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    $cities = json_decode(file_get_contents(database_path('seeders/data/cities.json')), true);

    foreach ($cities as $city) {
        DB::table('cities')->insert([
            'id' => $city['id'],
            'state_id' => $city['state_id'],
            'name' => $city['name'],
        ]);
    }
}

}

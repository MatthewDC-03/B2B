<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    $states = json_decode(file_get_contents(database_path('seeders/data/states.json')), true);

    foreach ($states as $state) {
        DB::table('states')->insert([
            'id' => $state['id'],
            'country_id' => $state['country_id'],
            'name' => $state['name'],
        ]);
    }
}

}

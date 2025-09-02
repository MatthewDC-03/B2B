<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    $countries = json_decode(file_get_contents(database_path('seeders/data/countries.json')), true);

    foreach ($countries as $country) {
        DB::table('countries')->insert([
            'id' => $country['id'],
            'name' => $country['name'],
            'iso2' => $country['iso2'],
            'iso3' => $country['iso3'],
            'phone_code' => $country['phone_code'] ?? null,
        ]);
    }
}

}

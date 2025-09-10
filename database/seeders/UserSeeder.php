<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'id' => 5, // Ensure this matches the seller_id in ProductSeeder
                'name' => 'Seller 5',
                'email' => 'seller5@example.com',
                'password' => Hash::make('password'), // Use a hashed password
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
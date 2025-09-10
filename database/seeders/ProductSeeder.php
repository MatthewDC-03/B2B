<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Products;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Products::insert([
            [
                'seller_id' => 1,
                'name' => 'Wireless Mouse',
                'categiry_id' => 1,
                'unit_of_measure' => 'piece',
                'moq' => 1,
                'description' => 'A high-quality wireless mouse with ergonomic design.',
                'price' => 25.99,
                'stock' => 50,
                'units_sold' => 10,
                'sku' => 'WM-1001',
                'average_rating' => 4.5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seller_id' => 1,
                'name' => 'Mechanical Keyboard',
                'description' => 'A durable mechanical keyboard with RGB lighting.',
                'price' => 75.49,
                'categiry_id' => 1,
                'unit_of_measure' => 'piece',
                'moq' => 1,
                'stock' => 30,
                'sku' => 'MK-2002',
                'units_sold' => 5,
                'average_rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seller_id' => 1,
                'name' => 'Gaming Headset',
                'description' => 'A comfortable gaming headset with surround sound.',
                'price' => 49.99,
                'categiry_id' => 1,
                'unit_of_measure' => 'piece',
                'moq' => 1,
                'sku' => 'GH-3003',
                'stock' => 20,
                'units_sold' => 8,
                'average_rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seller_id' => 1,
                'name' => 'USB-C Hub',
                'description' => 'A versatile USB-C hub with multiple ports.',
                'price' => 39.99,
                'categiry_id' => 1,
                'unit_of_measure' => 'piece',
                'moq' => 1,
                'stock' => 40,
                'sku' => 'UCH-4004',
                'units_sold' => 12,
                'average_rating' => 4.6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seller_id' => 1,
                'name' => 'Portable SSD',
                'description' => 'A fast and reliable portable SSD with 1TB capacity.',
                'price' => 99.99,
                'categiry_id' => 1,
                'unit_of_measure' => 'piece',
                'moq' => 1,
                'stock' => 15,
                'sku' => 'PSSD-5005',
                'units_sold' => 7,
                'average_rating' => 4.9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seller_id' => 1,
                'name' => 'Smartwatch',
                'description' => 'A stylish smartwatch with fitness tracking features.',
                'price' => 129.99,
                'categiry_id' => 1,
                'unit_of_measure' => 'piece',
                'moq' => 1,
                'stock' => 25,
                'sku' => 'SW-6006',
                'units_sold' => 9,
                'average_rating' => 4.4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
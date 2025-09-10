<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Raw Materials' => [
                'Steel',
                'Wood',
                'Plastic',
                'Chemicals',
            ],
            'Office Supplies' => [
                'Paper Products',
                'Writing Instruments',
                'Printers & Ink',
            ],
            'Packaging' => [
                'Boxes',
                'Plastic Wrap',
                'Labels',
                'Pallets',
            ],
            'Electronics' => [
                'Computers',
                'Networking Equipment',
                'Industrial Machines',
            ],
        ];

        foreach ($categories as $parent => $children) {
            $parentCategory = Category::create(['name' => $parent]);
            foreach ($children as $child) {
                Category::create([
                    'name' => $child,
                    'parent_id' => $parentCategory->id,
                ]);
            }
        }
    }
}

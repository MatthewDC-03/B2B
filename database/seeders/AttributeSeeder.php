<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attribute;
use App\Models\AttributeValue;

class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            'Color' => ['Red', 'Blue', 'Green', 'Black', 'White'],
            'Size' => ['Small', 'Medium', 'Large', 'XL'],
            'Material' => ['Plastic', 'Steel', 'Aluminum', 'Wood', 'Glass'],
            'Packaging' => ['Box', 'Pallet', 'Bundle', 'Roll'],
            'Voltage' => ['110V', '220V', '440V'],
            'Weight Unit' => ['kg', 'g', 'lbs'],
        ];

        foreach ($attributes as $attrName => $values) {
            $attribute = Attribute::create(['name' => $attrName]);

            foreach ($values as $val) {
                AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value' => $val,
                ]);
            }
        }
    }
}

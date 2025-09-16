<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Attribute;
use App\Models\AttributeValue;
class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'sku',
        'name',
        'description',
        'pricing_type',
        'price',
        'stock',
        'moq',
        'units_sold',
        'unit_of_measure',
        'average_rating',
        'category_id'
    ];

    /* -----------------------
     | Relationships
     ----------------------- */

    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Product belongs to a seller (User)
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function prices()
{
    return $this->hasMany(ProductPrice::class, 'product_id');
}
    // A product can have many images
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function variants(){

        return $this->hasMany(ProductVariant::class, 'product_id');

    }

    // Variations (colors, sizes, etc.)
    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    // Product reviews
    public function reviews()
    {
        return $this->hasMany(ProductReview::class,'product_id');
    }
    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'product_id');
    }

    /* -----------------------
     | Accessors
     ----------------------- */

    // Convenient: get primary image URL or fallback
    public function getPrimaryImageUrlAttribute(): ?string
    {
        $img = $this->primaryImage ?: $this->images->first();
        return $img ? $img->url : null;
    }



public function generateVariants(array $attributes)
{
    // Example $attributes = [
    //   'Color' => ['Red', 'Blue'],
    //   'Size'  => ['S', 'M']
    // ];

    $combinations = $this->cartesianProduct($attributes);

  foreach ($combinations as $combo) {
        // Build SKU like: BASESKU-RED-S (safe, uppercase)
        $parts = array_map(fn($v) => strtoupper(Str::slug($v, '')), array_values($combo));
        $sku = $this->sku . '-' . implode('-', $parts);

        // NOTE: requires a 'sku' column on product_variants (see below)
        $variant = $this->variants()->create([
            'sku' => $sku,
            'stock' => 0,
            'price_adjustment' => 0,
        ]);

        // Save attribute/value pairs for this variant (requires a pivot table & relation)
        foreach ($combo as $attrName => $value) {
            $attr = Attribute::where('name', $attrName)->first();
            $attrValue = AttributeValue::where('attribute_id', $attr->id)
                                       ->where('value', $value)->first();

            $variant->attributes()->create([
                'attribute_id' => $attr->id,
                'attribute_value_id' => $attrValue->id,
            ]);
        }
    }
}

private function cartesianProduct(array $arrays): array
{
    $result = [[]];
    foreach ($arrays as $property => $propertyValues) {
        $tmp = [];
        foreach ($result as $item) {
            foreach ($propertyValues as $value) {
                $tmp[] = array_merge($item, [$property => $value]);
            }
        }
        $result = $tmp;
    }
    return $result;
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Category;
class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'sku',
        'name',
        'description',
        'price',
        'stock',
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
}

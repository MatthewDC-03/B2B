<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'attribute_id',
        'attribute_value_id',
        'price_adjustment',
        'stock',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function value()
    {
        return $this->belongsTo(AttributeValue::class, 'attribute_value_id');
    }
    public function attributes()
    {
        return $this->hasMany(ProductVariantAttribute::class, 'product_variant_id');
    }
}

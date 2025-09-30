<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'sku',
        'option_key',
        'image_path',
        'attribute_id',
        'attribute_value_id',
        'price_adjustment',
        'stock',
        'moq',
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

    public function prices()
    {
        return $this->hasMany(ProductVariantPrice::class, 'product_variant_id');
    }

    public function images()
    {
        return $this->hasMany(ProductVariantImage::class, 'product_variant_id');
    }

    // Generate a temporary signed URL for the variant's image_path via Supabase
    public function getImageSignedUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }
        try {
            /** @var \App\Services\SupabaseService $svc */
            $svc = app(\App\Services\SupabaseService::class);
            return $svc->getSignedUrl($this->image_path, 3600);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'price',
    ];

    // Relationships
    public function cart()
    {
        return $this->belongsTo(Carts::class); // singular model name
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id'); // singular
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    // Optional: subtotal accessor
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }
}

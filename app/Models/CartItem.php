<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'price',
        'product_variant_id',
        'quantity',

    ];
    public function cart(){
        return $this->belongsTo(Carts::class);
    }
    public function product(){
        return $this->belongsTo(Products::class, 'product_id');
    }
    public function productVariant(){
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}

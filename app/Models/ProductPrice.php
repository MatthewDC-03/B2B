<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    protected $fillable = ['product_id', 'min_qty', 'max_qty', 'price'];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}

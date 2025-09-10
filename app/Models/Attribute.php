<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attribute extends Model
{
    use HasFactory;

    protected $fillable = ['name'];
     public function values()
    {
        return $this->hasMany(AttributeValue::class, 'attribute_id');
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}

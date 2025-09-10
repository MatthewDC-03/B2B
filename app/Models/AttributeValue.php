<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttributeValue extends Model
{
    use HasFactory;

    protected $fillable = ['attribute_id', 'value'];

   public function attribute()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id');
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}

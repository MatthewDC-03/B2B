<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Products;
use App\Models\User;


class ProductReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'review',
    ];

    /* -----------------------
     | Relationships
     ----------------------- */
    public function product()
    {
        return $this->belongsTo(Products::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /* public function updateAverageRating()
    {
        $this->average_rating = $this->reviews()->avg('rating');
        $this->save();
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    } */
    /* -----------------------
     | Boot method for auto-update
     ----------------------- */
    protected static function booted()
    {
        // When a review is created/updated/deleted → update average rating
        /* static::saved(function ($review) {
            $review->product->updateAverageRating();
        });

        static::deleted(function ($review) {
            $review->product->updateAverageRating();
        });*/
    } 
}

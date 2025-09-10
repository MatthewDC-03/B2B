<?php

namespace App\Services;

use App\Models\ProductReview;

class ProductReviewService
{
    /**
     * Create a new class instance.
     * @param array 
     */
    public function __construct()
    {
        //
    }

    public function createReview(int $productId, int $userId, array $data): ProductReview
{
    return ProductReview::create([
        'product_id' => $productId,
        'user_id'    => $userId,
        'rating'     => (int) ($data['rating'] ?? 1), // fallback to 1 star if missing
        'review'     => $data['review'] ?? null,
    ]);
}



}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductReviewRequest;
use App\Services\ProductReviewService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ProductReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }
    public function store(ProductReviewRequest $request, int $productId)
{
    $review = $this->reviewService->createReview(
        $productId,
        Auth::id(),
        $request->validated()
    );

    return response()->json([
        'success' => true,
        'message' => 'Review submitted successfully!',
        'review' => $review
    ]);
}



}

<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\User;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showProduct(Request $request, $id, $product_id)
{
    $perPage = 5;
    $page = (int) $request->input('page', 1);
    $limit = $page * $perPage; // total reviews to fetch
    $products = Products::all();
    $items = [];

    $product = Products::with(['images', 'reviews' => function($query) use ($limit) {
        $query->with('user')
              ->orderBy('created_at', 'desc')
              ->take($limit); // fetch all reviews up to current page
    }])->findOrFail($product_id);

    $totalReviews = $product->reviews()->count();

    return view('dashboard.user.buyer.product', compact(
        'product', 'page', 'perPage', 'totalReviews','products','items'
    ));
}


    public function loadMore(Request $request, $id)
{
    $page = (int) $request->get('page', 1);
    $perPage = 4;
    $categoryId = $request->get('category_id');

    // Base query
    $query = Products::orderBy('id'); // or 'created_at'
    if (!empty($categoryId)) {
        $query->where('category_id', $categoryId);
    }

    $products = $query->skip(($page - 1) * $perPage)
                      ->take($perPage)
                      ->get();

    // Fetch the user
    $user = User::findOrFail($id);

    $html = '';
    foreach ($products as $product) {
        $html .= view('components.product-card', [
            'product' => $product,
            'userId' => $user->id,
        ])->render();
    }

    return response()->json([
        'html' => $html,
        'nextPage' => $products->count() < $perPage ? null : $page + 1,
    ]);
}



}

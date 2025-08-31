<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\User;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showProduct($id, $product_id){
        $products = Products::all();
        $product = Products::with('images')->findOrFail($product_id);
        return view('dashboard.user.buyer.product', compact('product','products'));
    }

    public function loadMore(Request $request, $id)
{
    $page = $request->get('page', 1);
    $perPage = 4;

    // Ensure a consistent order to avoid duplicates
    $products = Products::orderBy('id')   // or 'created_at'
                        ->skip(($page - 1) * $perPage)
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

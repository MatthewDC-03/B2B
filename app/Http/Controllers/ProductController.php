<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\ProductVariant;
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
    },
    // Eager load variants and their attribute/value pairs
    'variants.attributes.attribute',
    'variants.attributes.value'
    ])->findOrFail($product_id);

    $totalReviews = $product->reviews()->count();

    // Build a grouped list of variant attributes: [ 'Color' => ['Red','Blue'], 'Size' => ['S','M'] ]
    $variantAttributes = [];
    $variantCombinations = [];
    foreach ($product->variants as $variant) {
        $combo = [
            'id' => $variant->id,
            'price_adjustment' => (float) ($variant->price_adjustment ?? 0),
            'stock' => (int) ($variant->stock ?? 0),
            'attributes' => [],
        ];
        foreach ($variant->attributes as $pvAttr) {
            if ($pvAttr->attribute && $pvAttr->value) {
                $label = $pvAttr->attribute->name;
                $value = $pvAttr->value->value;
                if (!isset($variantAttributes[$label])) {
                    $variantAttributes[$label] = [];
                }
                $variantAttributes[$label][] = $value;

                $combo['attributes'][$label] = $value;
            }
        }
        // Only add if it has at least one attribute pair
        if (!empty($combo['attributes'])) {
            $variantCombinations[] = $combo;
        }
    }
    // Make each values list unique and re-indexed
    foreach ($variantAttributes as $key => $vals) {
        $variantAttributes[$key] = array_values(array_unique($vals));
    }

    return view('dashboard.user.buyer.product', compact(
        'product', 'page', 'perPage', 'totalReviews','products','items','variantAttributes','variantCombinations'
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

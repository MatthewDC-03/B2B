<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showProduct($id, $product_id){
        $products = Products::all();
        $product = Products::findOrFail($product_id);
        return view('dashboard.user.buyer.product', compact('product','products'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = in_array($perPage, [10,25,50,100]) ? $perPage : 10;

        $query = Products::with([
            'seller:id,companyname',
            'category:id,name',
            'variants.attributes.attribute',
            'variants.attributes.value',
        ])->orderByDesc('created_at');

        // Optional search by name or SKU
        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search){
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate($perPage)->appends($request->query());

        return view('dashboard.admin.products.index', compact('products', 'perPage', 'search'));
    }
}

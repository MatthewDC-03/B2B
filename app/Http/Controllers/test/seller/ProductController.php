<?php

namespace App\Http\Controllers\test\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Products::where('seller_id', auth()->id())->paginate(10);
        return view('dashboard.user.seller.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all(); // admin-defined
        return view('dashboard.user.seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|unique:products,sku',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'moq' => 'required|integer|min:1',
            'unit_of_measure' => 'required|string|max:20',
            'prices.*.min_qty' => 'required|integer|min:1',
            'prices.*.max_qty' => 'nullable|integer|gte:prices.*.min_qty',
            'prices.*.price' => 'required|numeric|min:0',
        ]);

        $validated['seller_id'] = auth()->id();

            $products = Products::create($validated);

            if ($request->has('prices')) {
            foreach ($request->prices as $price) {
                $products->prices()->create($price);
            }
        }

        return redirect()->route('seller.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Products $product)
    {
        $this->authorize('update', $product); // optional: use policy for security
        return view('dashboard.user.seller.products.edit', compact('product'));
    }

    public function update(Request $request, Products $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'sku' => 'required|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'moq' => 'required|integer|min:1',
            'unit_of_measure' => 'required|string|max:20',
            'prices.*.min_qty' => 'required|integer|min:1',
            'prices.*.max_qty' => 'nullable|integer|gte:prices.*.min_qty',
            'prices.*.price' => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('seller.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Products $product)
    {
        $this->authorize('delete', $product);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Product deleted successfully.');
    }
}

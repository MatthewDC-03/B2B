<?php

namespace App\Http\Controllers\test\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Support\Str;
use App\Models\ProductVariantAttribute;

class ProductController extends Controller
{
    public function index()
    {
        $query = Products::where('seller_id', auth()->id());

        // Realtime search support for JSON requests
        if (request()->wantsJson()) {
            $q = trim((string) request('q', ''));
            if ($q !== '') {
                $query->where(function ($qb) use ($q) {
                    $qb->where('sku', 'like', "%{$q}%")
                       ->orWhere('name', 'like', "%{$q}%")
                       ->orWhere('description', 'like', "%{$q}%");
                });
            }

            $items = $query
                ->with(['prices' => function($r){ $r->orderBy('min_qty'); }])
                ->orderByDesc('created_at')
                ->limit(50)
                ->get(['id','sku','name','price','stock','units_sold','created_at']);

            return response()->json($items);
        }

        // Default HTML response with pagination
        $products = $query->with('prices')->paginate(10);
        return view('dashboard.user.seller.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all(); // admin-defined
    $attributes = Attribute::with('values')->get(); // eager load values

        return view('dashboard.user.seller.products.create', compact('categories', 'attributes'));
    }

   public function store(Request $request)
{
    $rules = [
        'sku' => 'required|unique:products,sku',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'pricing_type' => 'required|in:base,tiered',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'moq' => 'required|integer|min:1',
        'unit_of_measure' => 'required|string|max:20',

        // ✅ Variants validation for multi-attributes
        'variants' => 'nullable|array',
        'variants.*.attributes' => 'required|array|min:1',
        'variants.*.attributes.*.attribute_id' => 'required|exists:attributes,id',
        'variants.*.attributes.*.attribute_value_id' => 'required|exists:attribute_values,id',
        'variants.*.stock' => 'nullable|integer|min:0',
        'variants.*.price_adjustment' => 'nullable|numeric|min:0',
    ];

    if ($request->pricing_type === 'base') {
        $rules['price'] = 'required|numeric|min:0';
    }

    if ($request->pricing_type === 'tiered') {
        $rules['prices'] = 'required|array|min:1';
        $rules['prices.*.min_qty'] = 'required|integer|min:1';
        $rules['prices.*.max_qty'] = 'nullable|integer|gte:prices.*.min_qty';
        $rules['prices.*.price'] = 'required|numeric|min:0';
    }

    $validated = $request->validate($rules);
    $validated['seller_id'] = auth()->id();

    // Create main product
    $product = Products::create($validated);

    // ✅ Handle variants
    if ($request->has('variants')) {
        foreach ($request->variants as $variantData) {
            // create variant row
            $variant = $product->variants()->create([
                'sku' => $this->generateVariantSku($validated['sku'], $variantData),
                'stock' => $variantData['stock'] ?? 0,
                'price_adjustment' => $variantData['price_adjustment'] ?? 0,
            ]);

            // attach attributes
            foreach ($variantData['attributes'] as $attr) {
                $variant->attributes()->create([
                    'attribute_id' => $attr['attribute_id'],
                    'attribute_value_id' => $attr['attribute_value_id'],
                ]);
            }
        }
    }

    // ✅ Save tiered prices
    if ($request->pricing_type === 'tiered' && $request->has('prices')) {
        foreach ($request->prices as $price) {
            $product->prices()->create($price);
        }
    }

    return redirect()->route('seller.products.index')
        ->with('success', 'Product created successfully.');
}
    public function edit(Products $product)
    {
        $this->authorize('update', $product); // optional: use policy for security
        $categories = Category::all(); // Fetch all categories
        $attributes = Attribute::with('values')->get(); // fetch attributes for variants
        $product->load('prices', 'variants.attributes.attribute'); //
        return view('dashboard.user.seller.products.edit', compact('product', 'categories', 'attributes'));
    }

    public function update(Request $request, Products $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'sku' => 'required|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pricing_type' => 'required|in:base,tiered',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'moq' => 'required|integer|min:1',
            'unit_of_measure' => 'required|string|max:20',
            'prices.*.min_qty' => 'required|integer|min:1',
            'prices.*.max_qty' => 'nullable|integer|gte:prices.*.min_qty',
            'prices.*.price' => 'required|numeric|min:0',
        ]);

           if ($request->pricing_type === 'base') {
        $rules['price'] = 'required|numeric|min:0';
        }

        if ($request->pricing_type === 'tiered') {
            $rules['prices'] = 'required|array|min:1';
            $rules['prices.*.min_qty'] = 'required|integer|min:1';
            $rules['prices.*.max_qty'] = 'nullable|integer|gte:prices.*.min_qty';
            $rules['prices.*.price'] = 'required|numeric|min:0';
        }

         $validated = $request->validate($rules);

        $product->update($validated);

      // Handle tiered pricing
    $product->prices()->delete(); // clear old tiers
    if ($request->pricing_type === 'tiered' && $request->has('prices')) {
        foreach ($request->prices as $tier) {
            $product->prices()->create($tier);
        }
    }

        return redirect()->route('seller.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Products $product)
    {
        $this->authorize('delete', $product);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Product deleted successfully.');
    }

private function generateVariantSku($baseSku, $variantData)
{
    $parts = [];
    if (!empty($variantData['attributes'])) {
        foreach ($variantData['attributes'] as $attr) {
            if (!empty($attr['attribute_value_id'])) {
                $value = AttributeValue::find($attr['attribute_value_id']);
                if ($value) {
                    $parts[] = strtoupper(Str::slug($value->value, ''));
                }
            }
        }
    }

    return $baseSku . '-' . implode('-', $parts);
}


}

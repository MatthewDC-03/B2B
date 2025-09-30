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
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Services\ImageService;

class ProductController extends Controller
{
    public function index()
    {
        $query = Products::where('seller_id', auth()->id())
            ->withCount('variants');

        // Rows per page (validated against allowed values)
        $allowed = [1,10,20,30,40,50,100];
        $perPage = (int) request('per_page', 10);
        if (!in_array($perPage, $allowed, true)) { $perPage = 10; }

        // Realtime search support for JSON requests
        // inside index() when handling JSON requests
if (request()->wantsJson()) {
    $q = trim((string) request('q', ''));
    if ($q !== '') {
        $query->where(function ($qb) use ($q) {
            $qb->where('sku', 'like', "%{$q}%")
               ->orWhere('name', 'like', "%{$q}%");
        });
    }

    $paginator = $query
        ->with(['prices' => function($r){ $r->orderBy('min_qty'); }])
        ->orderByDesc('created_at')
        ->paginate($perPage, ['id','sku','name','price','stock','units_sold','created_at'])
        ->withQueryString();

    return response()->json([
        'data'  => array_map(function($p){
            return [
                'id' => $p->id,
                'sku' => $p->sku,
                'name' => $p->name,
                'price' => $p->price,
                'stock' => $p->stock,
                'units_sold' => $p->units_sold,
                // Signed URL computed server-side for private bucket
                'image_url' => $p->image_signed_url,
                'prices' => $p->prices?->map(fn($r)=>['min_qty'=>$r->min_qty,'max_qty'=>$r->max_qty,'price'=>$r->price])->values()->all() ?? [],
                'variants_count' => (int) ($p->variants_count ?? 0),
            ];
        }, $paginator->items()),
        // Rendered HTML (optional) — convenient if you want the server's pagination HTML
        'links' => $paginator->links()->render(),
        // Useful pagination meta for client-side construction
        'meta'  => [
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
        ],
    ]);
}


        // Default HTML response with pagination
        $products = $query->with('prices')->orderByDesc('created_at')->paginate($perPage)->withQueryString();
        return view('dashboard.user.seller.products.index', [
            'products' => $products,
            'perPage' => $perPage,
            'allowedPerPage' => $allowed,
        ]);
    }

    public function create()
    {
        $categories = Category::all(); // admin-defined
    $attributes = Attribute::with('values')->get(); // eager load values

        return view('dashboard.user.seller.products.create', compact('categories', 'attributes'));
    }

   public function store(Request $request)
{
    // Base rules
    $rules = [
        'sku' => ['required','unique:products,sku'],
        'name' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'pricing_type' => ['required', Rule::in(['base','tiered'])],
        'category_id' => ['required','exists:categories,id'],
        'moq' => ['required','integer','min:1'],
        'unit_of_measure' => ['required','string','max:20'],

        // Variants structure
        'variants' => ['nullable','array'],
        'variants.*.attributes' => ['required_with:variants','array','min:1'],
        'variants.*.attributes.*.attribute_id' => ['required','exists:attributes,id'],
        // attribute_value must belong to attribute via where
        'variants.*.attributes.*.attribute_value_id' => ['required','integer'],
        'variants.*.stock' => ['nullable','integer','min:0'],
        'variants.*.price_adjustment' => ['nullable','numeric','min:0'],
        // Optional variant-tiered pricing
        'variants.*.prices' => ['sometimes','array'],
        'variants.*.prices.*.min_qty' => ['sometimes','integer','min:1'],
        'variants.*.prices.*.max_qty' => ['nullable','integer'],
        'variants.*.prices.*.price' => ['sometimes','numeric','min:0.01'],
    ];

    // Stock rule depends on variants presence
    if ($request->filled('variants')) {
        $rules['stock'] = ['nullable'];
    } else {
        $rules['stock'] = ['required','integer','min:0'];
    }

    // Pricing rules
    if ($request->pricing_type === 'base') {
        $rules['price'] = ['required','numeric','min:0.01'];
    } elseif ($request->pricing_type === 'tiered') {
        $rules['prices'] = ['required','array','min:1'];
        $rules['prices.*.min_qty'] = ['required','integer','min:1'];
        $rules['prices.*.max_qty'] = ['nullable','integer'];
        $rules['prices.*.price'] = ['required','numeric','min:0.01'];
    }

    // Image rule (optional)
    $rules['image'] = ['sometimes','nullable','image','mimes:jpg,jpeg,png','max:2048'];

    // Validate
    $validated = $request->validate($rules);

    // Additional validation: attribute_value belongs to attribute, and duplicate combination prevention
    if (!empty($validated['variants'])) {
        $seen = [];
        foreach ($validated['variants'] as $idx => $variant) {
            $valueIds = [];
            foreach ($variant['attributes'] as $pair) {
                // Ensure attribute_value belongs to attribute
                $exists = DB::table('attribute_values')
                    ->where('id', $pair['attribute_value_id'])
                    ->where('attribute_id', $pair['attribute_id'])
                    ->exists();
                if (!$exists) {
                    abort(422, 'Attribute value does not belong to the specified attribute at variant index '.($idx));
                }
                $valueIds[] = (int) $pair['attribute_value_id'];
            }
            sort($valueIds);
            $sig = implode('-', $valueIds);
            if (isset($seen[$sig])) {
                abort(422, 'Duplicate variant attribute combinations detected.');
            }
            $seen[$sig] = true;
        }
    }

    // Persist within a transaction
    return DB::transaction(function () use ($validated, $request) {
        $data = $validated;
        $data['seller_id'] = auth()->id();
        $product = Products::create($data);

        $createdVariants = 0;
        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $variantData) {
                // Build option_key as sorted attribute_value ids
                $valueIds = array_map(fn($p) => (int) $p['attribute_value_id'], $variantData['attributes']);
                sort($valueIds);
                $optionKey = implode('-', $valueIds);

                // SKU: PRD{product_id}-{VALUES}
                $parts = [];
                foreach ($variantData['attributes'] as $pair) {
                    $val = AttributeValue::find($pair['attribute_value_id']);
                    if ($val) {
                        $parts[] = strtoupper(Str::slug($val->value, ''));
                    }
                }
                $sku = 'PRD' . $product->id . '-' . implode('-', $parts);

                $variant = $product->variants()->create([
                    'sku' => $sku,
                    'option_key' => $optionKey,
                    'stock' => $variantData['stock'] ?? 0,
                    'price_adjustment' => $variantData['price_adjustment'] ?? 0,
                ]);

                foreach ($variantData['attributes'] as $pair) {
                    $variant->attributes()->create([
                        'attribute_id' => $pair['attribute_id'],
                        'attribute_value_id' => $pair['attribute_value_id'],
                    ]);
                }

                // Optional variant tiered prices
                if (!empty($variantData['prices'])) {
                    foreach ($variantData['prices'] as $vp) {
                        $variant->prices()->create([
                            'min_qty' => $vp['min_qty'] ?? 1,
                            'max_qty' => $vp['max_qty'] ?? null,
                            'price' => $vp['price'],
                        ]);
                    }
                }

                $createdVariants++;
            }
        }

        // Nullify parent stock if variants exist
        if ($createdVariants > 0) {
            $product->stock = null;
            $product->save();
        }

        // Save product-level tiered prices
        if ($request->pricing_type === 'tiered' && $request->has('prices')) {
            foreach ($request->prices as $price) {
                $product->prices()->create($price);
            }
        }

        // Handle optional image upload to Supabase via ImageService
        try {
            if ($request->hasFile('image')) {
                /** @var ImageService $images */
                $images = app(ImageService::class);
                $path = $images->buildProductPath($product->id, $request->file('image'));
                $storedPath = $images->upload($request->file('image'), $path);
                $product->image_path = $storedPath; // store only path
                $product->save();
            }
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withErrors(['image' => 'Image upload failed, please try again.'])->withInput();
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Product created successfully.');
    });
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

        // Build rules cleanly (fix previous duplication bug)
        $rules = [
            'sku' => ['required','unique:products,sku,' . $product->id],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'pricing_type' => ['required', Rule::in(['base','tiered'])],
            'category_id' => ['required','exists:categories,id'],
            'moq' => ['required','integer','min:1'],
            'unit_of_measure' => ['required','string','max:20'],
            // allow variants in update payload, but we won't mutate variants here (non-destructive)
            'variants' => ['sometimes','array'],
        ];

        // Stock rule depends on variants presence in payload
        if ($request->filled('variants')) {
            $rules['stock'] = ['nullable'];
        } else {
            $rules['stock'] = ['required','integer','min:0'];
        }

        // Pricing rules
        if ($request->pricing_type === 'base') {
            $rules['price'] = ['required','numeric','min:0.01'];
        } elseif ($request->pricing_type === 'tiered') {
            $rules['prices'] = ['required','array','min:1'];
            $rules['prices.*.min_qty'] = ['required','integer','min:1'];
            $rules['prices.*.max_qty'] = ['nullable','integer'];
            $rules['prices.*.price'] = ['required','numeric','min:0.01'];
        }

        // Image rules (optional)
        $rules['image'] = ['sometimes','nullable','image','mimes:jpg,jpeg,png','max:2048'];
        $rules['delete_image'] = ['sometimes','boolean'];

        $validated = $request->validate($rules);

        DB::transaction(function () use ($product, $validated, $request) {
            $product->update($validated);

            // Reset and save product-level tiered prices
            $product->prices()->delete();
            if ($request->pricing_type === 'tiered' && $request->has('prices')) {
                foreach ($request->prices as $tier) {
                    $product->prices()->create($tier);
                }
            }

            // If variants are present in payload, nullify parent stock (do not modify variants here)
            if ($request->filled('variants')) {
                $product->stock = null;
                $product->save();
            }

            // Handle optional image replacement or deletion via ImageService
            try {
                if ($request->boolean('delete_image')) {
                    /** @var ImageService $images */
                    $images = app(ImageService::class);
                    if (!empty($product->image_path)) {
                        $images->delete($product->image_path);
                    }
                    $product->image_path = null;
                    $product->save();
                } elseif ($request->hasFile('image')) {
                    /** @var ImageService $images */
                    $images = app(ImageService::class);
                    // Delete old if exists
                    if (!empty($product->getOriginal('image_path'))) {
                        $images->delete($product->getOriginal('image_path'));
                    }
                    $newPath = $images->buildProductPath($product->id, $request->file('image'));
                    $storedPath = $images->upload($request->file('image'), $newPath);
                    $product->image_path = $storedPath;
                    $product->save();
                }
            } catch (\Throwable $e) {
                report($e);
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'image' => 'Image upload failed, please try again.',
                ]);
            }
        });

        return redirect()->route('seller.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Products $product)
    {
        $this->authorize('delete', $product);
        // Attempt to delete product and variant images from Supabase (non-fatal on failure)
        try {
            /** @var ImageService $images */
            $images = app(ImageService::class);
            if (!empty($product->image_path)) {
                $images->delete($product->image_path);
            }
            // Clean up variant images
            $product->loadMissing('variants');
            foreach ($product->variants as $variant) {
                if (!empty($variant->image_path)) {
                    $images->delete($variant->image_path);
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Product deleted successfully.');
    }

    // Return variants for a product with attribute combinations
    public function variants(Products $product)
    {
        $this->authorize('update', $product);
        $product->load(['variants.attributes.attribute', 'variants.attributes.value']);
        $variants = $product->variants->map(function($v){
            // Build human-readable combination
            $pairs = $v->attributes->map(function($pa){
                return ($pa->attribute?->name ?? 'Attr') . ':' . ($pa->value?->value ?? '');
            })->values()->all();
            return [
                'id' => $v->id,
                'sku' => $v->sku,
                'stock' => $v->stock,
                'price_adjustment' => $v->price_adjustment,
                'combination' => implode(', ', $pairs),
            ];
        })->values();
        return response()->json(['data' => $variants]);
    }

    // Quick inline update of a variant (stock, price_adjustment)
    public function updateVariant(Request $request, ProductVariant $variant)
    {
        // Ensure ownership
        $product = $variant->product;
        abort_unless($product && $product->seller_id === auth()->id(), 403);

        $data = $request->validate([
            'stock' => ['required','integer','min:0'],
            'price_adjustment' => ['required','numeric','min:0'],
            // Optional image update
            'image' => ['sometimes','nullable','image','mimes:jpg,jpeg,png','max:2048'],
            // Optional explicit delete of existing image
            'delete_image' => ['sometimes','boolean'],
        ]);

        $variant->update([
            'stock' => $data['stock'],
            'price_adjustment' => $data['price_adjustment'],
        ]);

        // Handle image replacement/deletion
        try {
            /** @var ImageService $images */
            $images = app(ImageService::class);
            if (!empty($data['delete_image'])) {
                if (!empty($variant->image_path)) {
                    $images->delete($variant->image_path);
                }
                $variant->image_path = null;
                $variant->save();
            } elseif ($request->hasFile('image')) {
                // Replace existing image
                if (!empty($variant->getOriginal('image_path'))) {
                    $images->delete($variant->getOriginal('image_path'));
                }
                $newPath = $images->buildVariantPath($variant->id, $request->file('image'));
                $storedPath = $images->upload($request->file('image'), $newPath);
                $variant->image_path = $storedPath;
                $variant->save();
            }
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'message' => 'Variant image update failed.'
            ], 422);
        }

        return response()->json([
            'message' => 'Variant updated',
            'data' => [
                'id' => $variant->id,
                'stock' => $variant->stock,
                'price_adjustment' => $variant->price_adjustment,
                'image_path' => $variant->image_path,
                'image_signed_url' => $variant->image_signed_url,
            ],
        ]);
    }

    // Quick inline delete of a variant
    public function destroyVariant(ProductVariant $variant)
    {
        // Ensure ownership
        $product = $variant->product;
        abort_unless($product && $product->seller_id === auth()->id(), 403);

        $variant->delete();

        return response()->json(['message' => 'Variant deleted']);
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

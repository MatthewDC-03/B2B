<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Category;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;

        $query = Products::with([
            'seller:id,companyname,email',
            'category:id,name',
        ])->orderByDesc('created_at');

        // Filter by category
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by seller
        if ($sellerId = $request->query('seller_id')) {
            $query->where('seller_id', $sellerId);
        }

        // Filter by approval status
        if ($request->has('is_approved')) {
            $query->where('is_approved', $request->query('is_approved') === '1');
        }

        // Search by name, SKU, or seller company name
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhereHas('seller', function ($sq) use ($search) {
                        $sq->where('companyname', 'ilike', "%{$search}%");
                    });
            });
        }

        $products = $query->paginate($perPage)->appends($request->query());

        // Get categories for filter dropdown
        $categories = Category::whereNull('parent_id')->orderBy('name')->get();

        // Get statistics
        $stats = [
            'total' => Products::count(),
            'approved' => Products::where('is_approved', true)->count(),
            'pending' => Products::where('is_approved', false)->count(),
            'in_stock' => Products::where('stock', '>', 0)->count(),
            'out_of_stock' => Products::where('stock', '<=', 0)->count(),
        ];

        return view('dashboard.admin.products.index', compact('products', 'categories', 'stats', 'perPage'));
    }

    /**
     * Show product details
     */
    public function show($id)
    {
        $product = Products::with([
            'seller',
            'category',
            'variants.attributes.attribute',
            'variants.attributes.value',
            'variants.prices',
            'images',
        ])->findOrFail($id);

        return view('dashboard.admin.products.show', compact('product'));
    }

    /**
     * Approve a product
     */
    public function approve($id)
    {
        $product = Products::findOrFail($id);

        DB::beginTransaction();
        try {
            $oldApproved = $product->is_approved;

            $product->is_approved = true;
            $product->moderation_notes = null;
            $product->save();

            // Logging handled by ProductObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Product approved successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve product: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reject/Remove a product
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $product = Products::findOrFail($id);

        DB::beginTransaction();
        try {
            $product->is_approved = false;
            $product->moderation_notes = $request->input('notes');
            $product->save();

            // Logging handled by ProductObserver

            DB::commit();

            return response()->json([
                'success' => true,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject product: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a product (soft moderation)
     */
    public function destroy($id)
    {
        $product = Products::findOrFail($id);

        DB::beginTransaction();
        try {
            // Logging handled by ProductObserver
            $product->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product: ' . $e->getMessage(),
            ], 500);
        }
    }
}

<?php
 
use App\Http\Controllers\test\seller\SupplierDashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AttributeValueController;
use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CompanyProfileController;
// use App\Http\Controllers\OrderController; // DEPRECATED - Consolidated into SupplierOrderController
use App\Http\Controllers\OrderMessageController;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductReviewController;
use App\Models\State;
use App\Models\City;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;



// Settings redirect from /settings to the authenticated user's settings page
Route::middleware(['auth'])->get('/settings', [UserController::class, 'settingsRedirect'])->name('settings.redirect');


#region Admin
//NOTES: add auth or is_admin middleware for security

// ----------------------------
// ADMIN ROUTES
// ----------------------------
Route::prefix('dashboard/admin')
    ->middleware(['auth:admin', 'is.admin', 'prevent-back-history'])
    ->name('dashboard.admin.')
    ->group(function () {
        // Admin dashboard
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('page');
        Route::get('/dashboard/chart-data', [\App\Http\Controllers\Admin\DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
        Route::post('/dashboard/clear-cache', [\App\Http\Controllers\Admin\DashboardController::class, 'clearCache'])->name('dashboard.clear-cache');

        // Legacy routes REMOVED - use Admin\UserAdminController instead
        // Old routes (lines 58-60) have been consolidated into dashboard.admin.users.* routes
        // - adminUserTable() → Admin\UserAdminController@index
        // - approveUser() → Admin\UserAdminController@approve  
        // - disapproveUser() → Admin\UserAdminController@reject

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\UserAdminController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\UserAdminController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [\App\Http\Controllers\Admin\UserAdminController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [\App\Http\Controllers\Admin\UserAdminController::class, 'reject'])->name('reject');
            Route::post('/{id}/activate', [\App\Http\Controllers\Admin\UserAdminController::class, 'activate'])->name('activate');
            Route::post('/{id}/deactivate', [\App\Http\Controllers\Admin\UserAdminController::class, 'deactivate'])->name('deactivate');
            Route::post('/{id}/suspend', [\App\Http\Controllers\Admin\UserAdminController::class, 'suspend'])->name('suspend');
            Route::post('/{id}/reset-password', [\App\Http\Controllers\Admin\UserAdminController::class, 'resetPassword'])->name('reset-password');
        });

        // Product Management
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ProductAdminController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\ProductAdminController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [\App\Http\Controllers\Admin\ProductAdminController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [\App\Http\Controllers\Admin\ProductAdminController::class, 'reject'])->name('reject');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\ProductAdminController::class, 'destroy'])->name('destroy');
        });

        // Order Management
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\OrderAdminController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\OrderAdminController::class, 'show'])->name('show');
        });

        // Invoice Management
        Route::prefix('invoices')->name('invoices.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\InvoiceAdminController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\InvoiceAdminController::class, 'show'])->name('show');
            Route::post('/{id}/mark-paid', [\App\Http\Controllers\Admin\InvoiceAdminController::class, 'markAsPaid'])->name('mark-paid');
            Route::post('/{id}/void', [\App\Http\Controllers\Admin\InvoiceAdminController::class, 'void'])->name('void');
            Route::post('/{id}/regenerate', [\App\Http\Controllers\Admin\InvoiceAdminController::class, 'regenerate'])->name('regenerate');
        });

        // Catalog Management (Categories & Attributes)
        Route::resource('categories', CategoryController::class);
        Route::resource('attributes', AttributeController::class);
        Route::resource('attributes.values', AttributeValueController::class)->shallow();

        // System Settings
        Route::prefix('system-settings')->name('system-settings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'store'])->name('store');
            Route::put('/', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'destroy'])->name('destroy');
        });

        // Audit Logs
        Route::prefix('audit-logs')->name('audit-logs.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\AuditLogController::class, 'show'])->name('show');
        });

        // Transactions history API (admin)
        Route::get('/transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])
            ->name('transactions.index');
        // Admin transactions page
        Route::get('/transactions/page', function () {
            return view('admin.transactions.index');
        })->name('transactions.page');
        // Admin transaction detail
        Route::get('/transactions/{id}', [\App\Http\Controllers\Admin\TransactionController::class, 'show'])
            ->whereNumber('id')
            ->name('transactions.show');

        // --- [B2B Wallet Top-Up] Admin approval routes (non-destructive addition) ---
        // These routes implement the admin approval workflow for wallet top-ups
        Route::prefix('wallet-topups')->name('wallet-topups.')->group(function () {
            Route::get('/pending', [\App\Http\Controllers\Admin\WalletTopupController::class, 'pending'])->name('pending');
            Route::get('/{id}/receipt', [\App\Http\Controllers\Admin\WalletTopupController::class, 'viewReceipt'])
                ->whereNumber('id')
                ->name('receipt');
            Route::post('/{id}/approve', [\App\Http\Controllers\Admin\WalletTopupController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [\App\Http\Controllers\Admin\WalletTopupController::class, 'reject'])->name('reject');

            // Render Blade UI for admin pending list (optional view)
            Route::get('/page', function () {
                return view('admin.wallet_topups.pending');
            })->name('page');
        });
        // --- [End Additions] ---

        // Admin Account Settings
        Route::get('/settings', [AdminController::class, 'settingsPage'])->name('settings.page');
        // Admin Settings - Change Password only
        Route::get('/settings/change-password', [AdminController::class, 'changePasswordForm'])->name('settings.password.form');
        Route::post('/settings/change-password', [AdminController::class, 'changePassword'])->name('settings.password.update');
        Route::post('/settings/check-current-password', [AdminController::class, 'checkCurrentPassword'])->name('settings.password.check');
        // Admin Settings - Platform Fees
        Route::post('/settings/fees', [AdminController::class, 'updateFees'])->name('settings.fees.update');
        // Admin Settings - Branding (Site Title)
        Route::post('/settings/branding', [AdminController::class, 'updateBranding'])->name('settings.branding.update');

        // Admin Wallet (Reporting page for system transaction fees only)
        Route::get('/admin-wallet', [\App\Http\Controllers\Admin\AdminWalletReportController::class, 'index'])
            ->name('adminwallet.index');

    });



Route::get('/force-logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->withErrors(['sessiontimeoutinactivity' => 'You have been logged out due to inactivity.']);
})->name('force.logout');


Route::get('/session-check', function () {
    return response()->json([
        'authenticated' => auth()->check()
    ]);
});


Route::get('/debug-auth', function() {
    return [
        'user' => auth()->user(),
        'id' => auth()->id()
    ];
});
#endregion

#region LOGIN-and-SIGNUP
// LOGIN
Route::post('/login-attempt', function(Request $request) {
    if ($request->input('login-type') === 'administrator') {
        return app(AdminController::class)->login($request);
    } else {
        return app(LoginController::class)->login($request);
    }
})->name('login.attempt');

Route::get('/', [LoginController::class, 'showLogin'])->name('login.attempt');
Route::post('/', [LoginController::class, 'login'])->name('login');


// SIGNUP
Route::get('/signup', [RegistrationController::class, 'showSignup'])->name('auth.signupform');
Route::post('/signup', [RegistrationController::class, 'handleSignup']);

// EMAIL / OTP VERIFICATION
Route::get('/verify-account', [OtpController::class, 'showVerifyAccount'])->name('auth.verify');
Route::post('/verifying-account', [OtpController::class, 'verifyAccount']);
Route::post('/resend-otp', [OtpController::class, 'resendOtp'])->name('resend.otp');


// FORGOT PASSWORD
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('forgot-password.form');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('forgot-password.send');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

#endregion


// NOTIFICATIONS
Route::middleware(['auth'])->group(function () {
    // Show notifications in a Blade view
    Route::get('/user/{id}/notifications', [NotificationController::class, 'showAll'])
        ->name('notifications.index');

    // Mark a specific notification as read
    Route::patch('/user/{id}/notifications/{notificationId}/read', [NotificationController::class, 'markAsRead'])
        ->whereUuid('notificationId')
        ->name('notifications.markAsRead');

    // Mark all notifications as read
    Route::patch('/user/{id}/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllRead');

    // Delete multiple notifications (bulk delete) - define BEFORE parameterized route to avoid conflicts
    Route::delete('/user/{id}/notifications/bulk-delete', [NotificationController::class, 'bulkDelete'])
        ->name('notifications.bulkDelete');

    // Delete a specific notification (restrict to UUID so it won't catch 'bulk-delete')
    Route::delete('/user/{id}/notifications/{notificationId}', [NotificationController::class, 'destroy'])
        ->whereUuid('notificationId')
        ->name('notifications.destroy');
});

#region User
// ----------------------------
// USER ROUTES
// ----------------------------
Route::middleware(['auth:web', 'prevent-back-history'])->group(function () {
    // --- [Buyer Dashboard] Minimal route to buyer dashboard view ---
    Route::get('/dashboard/buyer', function () {
        return view('dashboard.user.buyer.dashboard');
    })->name('buyer.dashboard');
    // Submit a review
    Route::post('/products/{product}/reviews', [ProductReviewController::class, 'store'])
        ->name('product.reviews.store');

    // Load more reviews (or products)
    Route::get('/user/{id}/products/load-more', [ProductController::class, 'loadMore'])
        ->name('products.loadMore');

    // Show single product
    Route::get('/user/{id}/products/{product_id}', [ProductController::class, 'showProduct'])
        ->name('products.show');

    Route::post('/user/{id}/products/{product_id}/cart', [CartController::class, 'store'])->name('carts.store');

    Route::get('/user/{id}/cart', [CartController::class, 'showCart'])->name('cart.show');
    Route::get('/user/{id}/cart/badge', [CartController::class, 'badge'])->name('cart.badge');

    // Delete a cart item
    Route::post('/user/{id}/cart/items/{itemId}/delete', [CartController::class, 'destroy'])->name('cart.items.destroy');

    // Update a cart item's quantity (AJAX)
    Route::post('/user/{id}/cart/items/{itemId}/quantity', [CartController::class, 'updateQuantity'])->name('cart.items.quantity');

    // Buyer Categories pages (handled by UserController)
    Route::get('/user/{id}/categories', [UserController::class, 'categories'])->name('buyer.categories.index');
    Route::get('/user/{id}/categories/{category}', [UserController::class, 'categoryProducts'])->name('buyer.categories.show');

    // User main page
    Route::get('/user/{id}', [UserController::class, 'show'])
        ->name('user.show');

    // Buyer Messages page
    Route::get('/user/{id}/messages', [UserController::class, 'messages'])
        ->name('buyer.messages.index');

          

    // Settings
    Route::get('/user/{id}/settings', [UserController::class, 'settings'])->name('user.settings.show');
    Route::get('/user/{id}/settings/change-password', [UserController::class, 'changePasswordForm'])->name('user.settings.password.form');
    Route::post('/user/{id}/settings/change-password', [UserController::class, 'changePassword'])->middleware('throttle:5,1')->name('user.settings.password.update');
    Route::post('/user/{id}/settings/check-current-password', [UserController::class, 'checkCurrentPassword'])->middleware('throttle:10,1')->name('user.settings.password.check');
    Route::get('/user/{id}/settings/policy/{policy}', [UserController::class, 'policyPage'])->name('user.settings.policy');
    Route::get('/user/{id}/settings/policies/{policy}', [UserController::class, 'policyStatic'])->name('user.settings.policies.show');

    // Company Profile (legacy, role-agnostic)
     // Company Profile

    Route::prefix('company/profile')->name('company.profile.')->group(function () {
        Route::get('/', [CompanyProfileController::class, 'show'])->name('show');
        Route::get('/edit', [CompanyProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [CompanyProfileController::class, 'update'])->name('update');
    });

    // Buyer-specific Company Profile routes
    Route::prefix('buyer/profile')->name('buyer.profile.')->group(function () {
        Route::get('/', [CompanyProfileController::class, 'showBuyer'])->name('show');
        Route::get('/edit', [CompanyProfileController::class, 'editBuyer'])->name('edit');
        Route::put('/update', [CompanyProfileController::class, 'updateBuyer'])->name('update');
    });

     // Seller Dashboard
    Route::prefix('seller')->name('seller.')->group(function () {
        // Seller Dashboard (accepts seller_id)
        Route::get('/dashboard', [SupplierDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/products', controller: App\Http\Controllers\test\seller\ProductController::class);
        // Fetch variants for a product (AJAX JSON)
        Route::get('/products/{product}/variants', [App\Http\Controllers\test\seller\ProductController::class, 'variants'])
            ->name('products.variants.index');
        // Quick edit/delete for variants (AJAX)
        Route::patch('/products/variants/{variant}', [App\Http\Controllers\test\seller\ProductController::class, 'updateVariant'])
            ->name('products.variants.update');
        Route::delete('/products/variants/{variant}', [App\Http\Controllers\test\seller\ProductController::class, 'destroyVariant'])
            ->name('products.variants.destroy');
        Route::post('/products/{product}/variants', [App\Http\Controllers\test\seller\ProductController::class, 'storeVariant'])->name('products.variants.store');
        Route::get('/attributes/{attribute}/values', [App\Http\Controllers\test\seller\ProductController::class, 'getValues'])->name('seller.attributes.values');

        Route::get('/orders', [\App\Http\Controllers\SupplierOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\SupplierOrderController::class, 'show'])->name('orders.show');

        // Seller actions: approve/reject/ship/complete order (consolidated into SupplierOrderController)
        Route::post('/orders/{order}/approve', [\App\Http\Controllers\SupplierOrderController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{order}/reject', [\App\Http\Controllers\SupplierOrderController::class, 'reject'])->name('orders.reject');
        Route::post('/orders/{order}/ship', [\App\Http\Controllers\SupplierOrderController::class, 'ship'])->name('orders.ship');
        Route::post('/orders/{order}/complete', [\App\Http\Controllers\SupplierOrderController::class, 'complete'])->name('orders.complete');

        // Supplier invoices
        Route::get('/invoices', [\App\Http\Controllers\Supplier\InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [\App\Http\Controllers\Supplier\InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\Supplier\InvoiceController::class, 'download'])->name('invoices.download');

        

        // Seller Settings
        Route::get('/{id}/settings', [UserController::class, 'sellerSettings'])->name('settings.show');
        Route::get('/{id}/settings/change-password', [UserController::class, 'sellerChangePasswordForm'])->name('settings.password.form');
        Route::get('/{id}/settings/policies/{policy}', [UserController::class, 'policyStaticSeller'])->name('settings.policies.show');
    });

    // Supplier-specific Company Profile routes (outside seller prefix for clean path)
    Route::prefix('supplier/profile')->name('supplier.profile.')->group(function () {
        Route::get('/', [CompanyProfileController::class, 'showSupplier'])->name('show');
        Route::get('/edit', [CompanyProfileController::class, 'editSupplier'])->name('edit');
        Route::put('/update', [CompanyProfileController::class, 'updateSupplier'])->name('update');
    });

    // Seller Messages routes (outside seller prefix to match controller expectations)
    Route::get('/user/{id}/seller/messages', [SupplierDashboardController::class, 'messages'])
        ->name('seller.messages.index');
    
    // Load messages between seller and a specific buyer
    Route::get('/user/{sellerId}/seller/messages/{buyerId}', [SupplierDashboardController::class, 'getMessages'])
        ->name('seller.messages.get');
    
    // Send a message from seller to a buyer
    Route::post('/user/{sellerId}/seller/messages', [SupplierDashboardController::class, 'storeMessage'])
        ->name('seller.messages.store');
});

    // Buyer order page
Route::prefix('user')->group(function () {
    Route::get('/orders/page', action: [\App\Http\Controllers\Buyer\OrderController::class, 'index'])->name('buyer.orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Buyer\OrderController::class, 'show'])->name('buyer.orders.show');
    Route::post('/orders', [\App\Http\Controllers\Buyer\OrderController::class, 'store'])->name('buyer.orders.store');

    Route::post('/orders/{order}/cancel', [\App\Http\Controllers\Buyer\OrderController::class, 'cancel'])->name('buyer.orders.cancel');

    // Buyer invoices
    Route::get('/invoices/page', [\App\Http\Controllers\Buyer\InvoiceController::class, 'index'])->name('buyer.invoices.index');
    Route::get('/invoices/{invoice}', [\App\Http\Controllers\Buyer\InvoiceController::class, 'show'])->name('buyer.invoices.show');
    Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\Buyer\InvoiceController::class, 'download'])->name('buyer.invoices.download');

    // Buyer messaging endpoints (include {id} to match controller and front-end calls)
    // Send a message by resolving order from buyer_id (route {id}) and seller_id (query/body)
    Route::post('/{id}/orders/messages', [OrderMessageController::class, 'store'])->name('buyer.orders.messages.storeBySeller');
    // Load messages for a specific order (optionally filter with seller_id)
    Route::get('/{id}/orders/{order}/messages', [OrderMessageController::class, 'index'])->name('buyer.orders.messages.index');
    // Send a message tied to a specific order
    Route::post('/{id}/orders/{order}/messages', [OrderMessageController::class, 'store'])->name('buyer.orders.messages.store');

    // Legacy fallback: handle GET without {id} in path to avoid 404s from older clients
    Route::get('/orders/{order}/messages', function (\Illuminate\Http\Request $request, $order) {
        if (!auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        return app(\App\Http\Controllers\OrderMessageController::class)
            ->index($request, auth()->id(), $order);
    })->name('buyer.orders.messages.index.legacy');
    });



    // Wallet routes
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/', [\App\Http\Controllers\WalletController::class, 'index'])->name('index');
        Route::get('/transactions', [\App\Http\Controllers\WalletController::class, 'transactions'])->name('transactions');
        // Transaction detail view (role-aware: buyer/supplier)
        Route::get('/transactions/{id}', [\App\Http\Controllers\WalletController::class, 'showTransaction'])
            ->whereNumber('id')
            ->name('transactions.show');
        // Legacy immediate top-up endpoint (feature-flagged)
        if (!config('wallet.topup.disable_legacy', true)) {
            Route::post('/top-up', [\App\Http\Controllers\WalletController::class, 'topUp'])->name('topup');
        }
        Route::post('/pay/{order}', [\App\Http\Controllers\WalletController::class, 'payOrder'])->name('pay');
        Route::post('/refund/{order}', [\App\Http\Controllers\WalletController::class, 'refundOrder'])->name('refund');

        // --- [B2B Wallet Top-Up] Non-destructive user endpoints for admin-approved workflow ---
        // New endpoints for creating and viewing top-up requests (pending admin approval)
        Route::get('/topups', [\App\Http\Controllers\WalletTopupController::class, 'index'])->name('topups.index');
        // Render Blade UI for user top-up form/history, role-aware (buyer/seller)
        // NOTE: define static route BEFORE the dynamic {id} route to avoid capturing 'page' as {id}
        Route::get('/topups/page', function () {
            $user = auth()->user();
            $role = strtolower((string) ($user->role ?? 'buyer'));
            if ($role === 'supplier') {
                return view('wallet.topups.seller');
            }
            return view('wallet.topups.buyer');
        })->name('topups.page');
        // Constrain {id} to numbers to avoid accidental captures
        Route::get('/topups/{id}', [\App\Http\Controllers\WalletTopupController::class, 'show'])
            ->whereNumber('id')
            ->name('topups.show');
        Route::get('/topups/{id}/receipt', [\App\Http\Controllers\WalletTopupController::class, 'viewReceipt'])
            ->whereNumber('id')
            ->name('topups.receipt');
        Route::post('/topups', [\App\Http\Controllers\WalletTopupController::class, 'store'])->name('topups.store');
        // --- [End Additions] ---

        // --- [Receipt Upload] Transaction receipt management endpoints ---
        Route::prefix('transactions/{transaction}')->name('transactions.')->group(function () {
            Route::post('/receipt', [\App\Http\Controllers\WalletReceiptController::class, 'upload'])->name('receipt.upload');
            Route::get('/receipt', [\App\Http\Controllers\WalletReceiptController::class, 'view'])->name('receipt.view');
            Route::delete('/receipt', [\App\Http\Controllers\WalletReceiptController::class, 'delete'])->name('receipt.delete');
        });
        // --- [End Additions] ---
    });




#endregion

// ----------------------------
// PENDING VIEW (WAITING FOR APPROVAL)
// ----------------------------
Route::get('/pending', function () {
    return view('auth.pending');
});



Route::get('Api/states/{country_id}', function ($country_id) {
    return State::where('country_id', $country_id)->get(['id', 'name']);
});

Route::get('Api/cities/{state_id}', function ($state_id) {
    return City::where('state_id', $state_id)->get(['id', 'name']);
});





#region Logout
//LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout-admin', [AdminController::class, 'logout'])->name('logout.admin');
#endregion



#region Test
Route::get('/cloudinary-test', function () {
    return view('cloudinary-test');
});

Route::post('/cloudinary-test', function (Request $request) {
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
    ]);

    $uploadedFileUrl = Cloudinary::upload(
        $request->file('image')->getRealPath(),
        ['folder' => 'b2b-test']
    )->getSecurePath();

    return back()->with('success', 'Uploaded!')->with('url', $uploadedFileUrl);
});
#endregion

// Test route for branding verification
Route::get('/test-branding-final', function () {
    return view('test-branding-final');
})->name('test.branding.final');
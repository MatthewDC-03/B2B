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
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\BuyerOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderStoreController;
use App\Http\Controllers\OrderMessageController;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductReviewController;
use App\Models\State;
use App\Models\City;

// LOGIN
Route::post('/login-attempt', function(Request $request) {
    if ($request->input('login-type') === 'administrator') {
        return app(AdminController::class)->login($request);
    } else {
        return app(AuthController::class)->login($request);
    }
})->name('login.attempt');

Route::get('/', [LoginController::class, 'showLogin'])->name('login.attempt');
Route::post('/', [LoginController::class, 'login'])->name('login');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout-admin', [AdminController::class, 'logout'])->name('logout.admin');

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

// NOTIFICATIONS
Route::middleware(['auth'])->group(function () {
    // Show notifications in a Blade view
    Route::get('/user/{id}/notifications', [NotificationController::class, 'showAll'])
        ->name('notifications.index');

    // Mark a specific notification as read
    Route::patch('/user/{id}/notifications/{notificationId}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.markAsRead');

    // Delete a specific notification
    Route::delete('/user/{id}/notifications/{notificationId}', [NotificationController::class, 'destroy'])
    ->name('notifications.destroy');

    // Delete multiple notifications (bulk delete)
    Route::delete('/user/{id}/notifications/bulk-delete', [NotificationController::class, 'bulkDelete'])
    ->name('notifications.bulkDelete');


});

// ----------------------------
// ADMIN ROUTES
// ----------------------------
Route::prefix('dashboard/admin')
    ->middleware('is.admin')
    ->group(function () {
        Route::get('/', [AdminController::class, 'adminPage'])->name('admin.page');
        Route::get('/logs', [AdminController::class, 'showLogs'])->name('admin.logs');
        Route::get('/user-table', [AdminController::class, 'adminUserTable'])->name('admin.user.table');
        Route::post('/user/{id}/approve', [AdminController::class, 'approveUser'])->name('admin.user.approve');
        Route::post('/user/{id}/disapprove', [AdminController::class, 'disapproveUser'])->name('admin.user.disapprove');
    });

// ----------------------------
// USER ROUTES
// ----------------------------
Route::middleware(['auth:web',  'prevent-back-history'])->group(function () {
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



          // Company Profile
    Route::prefix('company/profile')->name('company.profile.')->group(function () {
        Route::get('/', [CompanyProfileController::class, 'show'])->name('show');
        Route::get('/edit', [CompanyProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [CompanyProfileController::class, 'update'])->name('update');
    });

     // Seller Dashboard
    Route::prefix('seller')->name('seller.')->group(function () {
        // Seller Dashboard (accepts seller_id)
        Route::get('/dashboard/{seller_id}', [SupplierDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/products', controller: App\Http\Controllers\test\seller\ProductController::class);
        Route::post('/products/{product}/variants', [ProductController::class, 'storeVariant'])->name('products.variants.store');
        Route::get('/attributes/{attribute}/values', [ProductController::class, 'getValues'])->name('seller.attributes.values');


    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    // Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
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

   // User order page
    Route::middleware(['auth:web'])->prefix('user/{id}')->group(function () {
    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('buyer.orders.index');
    Route::get('/orders/{idOrder}', [BuyerOrderController::class, 'show'])->name('buyer.orders.show');
    Route::post('/orders', [BuyerOrderStoreController::class, 'store'])->name('buyer.orders.store');
    // Send a message by resolving order from buyer_id (route {id}) and seller_id (query/body)
    Route::post('/orders/messages', [OrderMessageController::class, 'store'])->name('buyer.orders.messages.storeBySeller');
    Route::get('/orders/{order}/messages', [OrderMessageController::class, 'index'])->name('buyer.orders.messages.index');
    Route::post('/orders/{order}/messages', [OrderMessageController::class, 'store'])->name('buyer.orders.messages.store');
});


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


#region Admin
//NOTES: add auth or is_admin middleware for security
Route::prefix('dashboard.admin')
    ->middleware(['is.admin', 'prevent-back-history'])
    ->name('dashboard.admin.')
    ->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('attributes', AttributeController::class);
        Route::resource('attributes.values', AttributeValueController::class)->shallow();
    });


#endregion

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

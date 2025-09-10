<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OtpController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductReviewController;
use App\Models\State;
use App\Models\City;

// LOGIN

Route::get('/', [LoginController::class, 'showLogin'])->name('login.attempt');
Route::post('/', [LoginController::class, 'login'])->name('login');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout-admin', [AdminController::class, 'logout'])->name('logout');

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

// ----------------------------
// ADMIN ROUTES
// ----------------------------
Route::prefix('dashboard/admin')->group(function () {
    Route::get('/', [AdminController::class, 'adminPage'])->name('admin.page');
    Route::get('/logs', [AdminController::class, 'showLogs'])->name('admin.logs');
    // Approve / Disapprove routes
    Route::get('/user-table', [AdminController::class, 'adminUserTable'])->name('admin.user.table');
    Route::post('/user/{id}/approve', [AdminController::class, 'approveUser'])->name('admin.user.approve');
    Route::post('/user/{id}/disapprove', [AdminController::class, 'disapproveUser'])->name('admin.user.disapprove');
});

// ----------------------------
// USER ROUTES
// ----------------------------
Route::middleware(['auth:web'])->group(function () {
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

    // User main page
    Route::get('/user/{id}', [UserController::class, 'show'])
        ->name('user.show');
});


// ----------------------------
// PENDING VIEW (WAITING FOR APPROVAL)
// ----------------------------
Route::get('/pending', function () {
    return view('auth.pending');
});

// ----------------------------
// ----------------------------
// Route::get('/test-drive', function () {
//     Storage::disk('google')->put('hello.txt', 'Hi Google Drive!');
//     return 'Uploaded to Google Drive!';
// });

Route::middleware(['auth'])->group(function () {
    Route::prefix('company/profile')->name('company.profile.')->group(function () {
        Route::get('/', [CompanyProfileController::class, 'show'])->name('show');
        Route::get('/edit', [CompanyProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [CompanyProfileController::class, 'update'])->name('update');
    });
});


Route::get('Api/states/{country_id}', function ($country_id) {
    return State::where('country_id', $country_id)->get(['id', 'name']);
});

Route::get('Api/cities/{state_id}', function ($state_id) {
    return City::where('state_id', $state_id)->get(['id', 'name']);
});

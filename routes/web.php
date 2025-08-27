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

// ----------------------------
// AUTH ROUTES
// ----------------------------

// LOGIN
Route::get('/', [LoginController::class, 'showLogin'])->name('login.attempt');
Route::post('/', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// SIGNUP
Route::get('/signup', [RegistrationController::class, 'showSignup'])
    ->name('auth.signupform')
    ->middleware('guest');
Route::post('/signup', [RegistrationController::class, 'handleSignup'])
    ->middleware('guest');

// EMAIL / OTP VERIFICATION
Route::get('/verify-account', [OtpController::class, 'showVerifyAccount'])->name('auth.verify');
Route::post('/verifying-account', [OtpController::class, 'verifyAccount']);
Route::post('/resend-otp', [OtpController::class, 'resendOtp'])->name('resend.otp');

// FORGOT PASSWORD
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
    ->name('forgot-password.form')
    ->middleware('guest');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->name('forgot-password.send')
    ->middleware('guest');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset')
    ->middleware('guest');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->name('password.update')
    ->middleware('guest');

// ----------------------------
// ADMIN ROUTES (Protected)
// ----------------------------
Route::prefix('dashboard/admin')
    ->middleware(['auth']) // ✅ only authenticated users
    ->group(function () {
        Route::get('/', [AdminController::class, 'adminPage'])->name('admin.page');

        // Approve / Disapprove routes
        Route::get('/user-table', [AdminController::class, 'adminUserTable'])->name('admin.user.table');
        Route::post('/user/{id}/approve', [AdminController::class, 'approveUser'])->name('admin.user.approve');
        Route::post('/user/{id}/disapprove', [AdminController::class, 'disapproveUser'])->name('admin.user.disapprove');
    });

// ----------------------------
// USER ROUTES (Protected)
// ----------------------------
Route::middleware(['auth'])->group(function () {
    // Load more first (more specific)
    Route::get('/user/{id}/products/load-more', [ProductController::class, 'loadMore'])->name('products.loadMore');

    // Product show route after
    Route::get('/user/{id}/products/{product_id}', [ProductController::class, 'showProduct'])->name('products.show');

    // User main page
    Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
});

// ----------------------------
// DASHBOARD (ROLE-BASED Protected)
// ----------------------------
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return 'Welcome to Admin Dashboard';
        } elseif (auth()->user()->role === 'buyer') {
            return 'Welcome to Buyer Dashboard';
        } elseif (auth()->user()->role === 'supplier') {
            return 'Welcome to Supplier Dashboard';
        } else {
            return 'Authentication Error';
        }
    });
});


// ----------------------------
// PENDING VIEW (WAITING FOR APPROVAL)
// ----------------------------
Route::get('/pending', function () {
    return view('auth.pending');
})->middleware('auth'); // ✅ only logged-in users waiting for approval

// ----------------------------
// TEST ROUTE (Optional)
// ----------------------------
// Route::get('/test-drive', function () {
//     Storage::disk('google')->put('hello.txt', 'Hi Google Drive!');
//     return 'Uploaded to Google Drive!';
// });

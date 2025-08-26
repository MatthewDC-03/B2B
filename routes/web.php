<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\Api\AddressController;
use App\Models\State;
use App\Models\City;

//AUTH-LOGIN
Route::get('/',[AuthController::class,'showLogin'])->name('login');
Route::post('/',[AuthController::class,'login']);

Route::post('/login-attempt', function(Request $request) {
    if ($request->input('login-type') === 'administrator') {
        return app(AdminController::class)->login($request);
    } else {
        return app(AuthController::class)->login($request);
    }
})->name('login.attempt');
//AUTH-SIGNUP
Route::get('/signup',[AuthController::class,'showSignup'])->name('auth.signupform');
Route::post('/signup',[AuthController::class,'handleSignup']);
//AUTH-LOGOUT

// AUTH-EMAIL-VERRIFICATION
Route::get('/verify-account',[AuthController::class, 'verifyAccount'])->name('auth.verify');
Route::post('/verifying-account',[AuthController::class, 'useractivation'])->name('auth.verifyotp');
// AUTH-EMAIL-RESEND-OTP
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');
// FORGOT-PASSWORD
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('forgot-password.form');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('forgot-password.send');
// FORGOT-PASSWORD: CHANGE NEW PASSWORD
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// ADMIN ROUTE
Route::prefix('dashboard/admin')->group(function () {
    Route::get('/', [AdminController::class, 'adminPage'])->name('admin.page');

    // Approve / Disapprove routes
    Route::get('/user-table', [AdminController::class, 'adminUserTable'])->name('admin.user.table');
    Route::post('/user/{id}/approve', [AdminController::class, 'approveUser'])->name('admin.user.approve');
    Route::post('/user/{id}/disapprove', [AdminController::class, 'disapproveUser'])->name('admin.user.disapprove');
});

// USER ROUTE
Route::middleware(['auth'])->group(function () {

    // Load more first (more specific)
    Route::get('/user/{id}/products/load-more', [ProductController::class, 'loadMore'])->name('products.loadMore');

    // Product show route after
    Route::get('/user/{id}/products/{product_id}', [ProductController::class, 'showProduct'])->name('products.show');

    // User main page
    Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');

});


// LOG OUT
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/'); // redirect to your login page
})->name('logout');

// AUTH-WAITING-FOR-APPROVAL
Route::get('/pending', function(){
    return view('auth.pending');
});



//PLACEHOLDER-DASHBOARD-ADMIN

Route::get('/dashboard',  function(){


    if(auth()->user()->role==='admin'){
    return 'Welcome to Admin Dashboard';
    }elseif
    //PLACEHOLDER-DASHBOARD-BUYER
    (auth()->user()->role==='buyer'){
    return 'Welcome to Buyer Dashboard';
    }elseif
    //PLACEHOLDER-DASHBOARD-Supplier
    (auth()->user()->role==='supplier'){
    return 'Welcome to Supplier Dashboard';
    }else{
        return 'Authentication Error';
    }
}) -> middleware('auth');


//Google Drive Test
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

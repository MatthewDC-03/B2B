<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Observers\UserObserver;
use App\Models\Products;
use App\Observers\ProductObserver;
use App\Models\UserNotification;
use App\Models\OrderMessage;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
        Products::observe(ProductObserver::class);

        // Share unread counts with the supplier navbar component
        View::composer('components.supplier-vertical-navbar', function ($view) {
            $supplierUnreadNotifs = 0;
            $supplierUnreadMessages = 0;
            if (Auth::check()) {
                $uid = Auth::id();
                try {
                    $supplierUnreadNotifs = UserNotification::where('user_id', $uid)
                        ->where(function ($q) {
                            $q->whereNull('is_read')->orWhere('is_read', false);
                        })
                        ->count();
                } catch (\Throwable $e) {
                    $supplierUnreadNotifs = 0;
                }
                try {
                    $supplierUnreadMessages = OrderMessage::where('receiver_id', $uid)
                        ->whereNull('read_at')
                        ->count();
                } catch (\Throwable $e) {
                    $supplierUnreadMessages = 0;
                }
            }

            $view->with(compact('supplierUnreadNotifs', 'supplierUnreadMessages'));
        });
    }


}

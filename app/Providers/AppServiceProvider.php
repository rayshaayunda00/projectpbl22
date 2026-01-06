<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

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
        // Share user, cart count, and notification count to all views
        View::composer('*', function ($view) {

            $user = Auth::user();
            $cartCount = 0;
            $notificationCount = 0;

            if (Auth::check()) {

                // user login
                $user = Auth::user();

                // hitung cart
                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();

                // hitung notifikasi belum dibaca (pakai kolom is_read)
                $notificationCount = \App\Models\Notification::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
            }

            // kirim variabel ke semua blade
            $view->with('user', $user);
            $view->with('cartCount', $cartCount);
            $view->with('notificationCount', $notificationCount);
        });
    }
}

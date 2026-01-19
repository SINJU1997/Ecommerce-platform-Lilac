<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
    public function boot()
    {
        View::composer('*', function ($view) {

            if (Auth::check()) {

                $cartItems = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->get();

                $cartCount = $cartItems->sum('quantity');
            } else {

                $cartItems = collect(); // empty collection
                $cartCount = 0;
            }

            $view->with([
                'cartItems' => $cartItems,
                'cartCount' => $cartCount
            ]);
        });
    }
}

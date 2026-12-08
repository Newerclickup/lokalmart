<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Observers\OrderObserver;
use App\Observers\ProductObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        Product::observe(ProductObserver::class);
        Order::observe(OrderObserver::class);

        View::composer('layouts.app', function ($view): void {
            $cartCount = 0;
            if (Auth::check()) {
                $cartCount = (int) CartItem::where('user_id', Auth::id())->sum('quantity');
            }
            $view->with('headerCartCount', $cartCount);
        });
    }
}

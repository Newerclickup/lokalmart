<?php

namespace App\Providers;

use App\Models\CartItem;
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

        View::composer('layouts.app', function ($view): void {
            $cartCount = 0;
            if (Auth::check()) {
                $cartCount = (int) CartItem::where('user_id', Auth::id())->sum('quantity');
            }
            $view->with('headerCartCount', $cartCount);
        });
    }
}

<?php

namespace App\Providers;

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
        // عدد المنتجات في السلة (بيظهر في الهيدر)
        View::composer('*', function ($view) {
            $view->with('cartCount', array_sum(session('cart', [])));
        });
    }
}

<?php

namespace App\Providers;
use App\Models\GioHang;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;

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
        View::composer('*', function ($view) {
        $categories = Category::whereNull('DanhmucCha')
            ->with('children')
            ->get();

        $view->with('categories', $categories);
    });

    View::composer('*', function ($view) {
    if (session()->has('user')) {
        $cart = GioHang::where('user_id', session('user')->id)
            ->with('chiTiet.sanPham')
            ->first();
        $view->with('cart', $cart);
    }
});
    }
}

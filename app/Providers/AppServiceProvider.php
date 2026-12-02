<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\CartService;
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
        try {
            $settings = Setting::allAsArray();
        } catch (\Throwable $e) {
            $settings = Setting::defaults();
        }

        View::share('siteSettings', $settings);

        View::composer('layouts.store', function ($view) {
            try {
                $view->with([
                    'cartCount' => app(CartService::class)->count(),
                    'navCategories' => Category::active()->orderBy('sort_order')->get(),
                ]);
            } catch (\Throwable $e) {
                $view->with(['cartCount' => 0, 'navCategories' => collect()]);
            }
        });
    }
}

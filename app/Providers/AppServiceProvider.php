<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.site-navbar', function ($view): void {
            $view->with([
                'cartCount' => app(CartService::class)->count(),
                'navCategories' => Category::query()
                    ->active()
                    ->topLevel()
                    ->with(['children' => fn ($query) => $query->active()])
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->take(6)
                    ->get(),
            ]);
        });

        View::composer(['components.site-navbar', 'layouts.guest', 'shop.show'], function ($view): void {
            $view->with(
                'freeDeliveryThreshold',
                app(CartService::class)->freeShippingThreshold(),
            );
        });

        View::composer('components.site-footer', function ($view): void {
            $view->with(
                'footerCategories',
                Category::query()
                    ->active()
                    ->topLevel()
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->take(5)
                    ->get(),
            );
        });

        View::composer('layouts.navigation', function ($view): void {
            $view->with(
                'pendingOrderCount',
                Order::query()->where('status', Order::STATUS_PENDING)->count(),
            );
        });
    }
}

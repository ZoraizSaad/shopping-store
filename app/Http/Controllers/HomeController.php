<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HomepageFeature;
use App\Models\Product;
use App\Services\CartService;
use App\Services\HeroService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly HeroService $hero,
    ) {}

    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->topLevel()
            ->with([
                'children' => fn ($query) => $query->active(),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredProducts = Product::query()
            ->active()
            ->featured()
            ->with(['category', 'sizes'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::query()
            ->active()
            ->with(['category', 'sizes'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(8)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = $latestProducts->take(4);
        }

        $features = HomepageFeature::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $freeDeliveryThreshold = $this->cart->freeShippingThreshold();
        $hero = $this->hero->content();

        return view('welcome', compact('categories', 'featuredProducts', 'latestProducts', 'features', 'freeDeliveryThreshold', 'hero'));
    }
}

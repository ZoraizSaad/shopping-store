<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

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

        $freeDeliveryThreshold = $this->cart->freeShippingThreshold();

        return view('welcome', compact('categories', 'featuredProducts', 'latestProducts', 'freeDeliveryThreshold'));
    }
}

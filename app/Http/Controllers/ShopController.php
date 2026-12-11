<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Product::query()
            ->active()
            ->with(['category', 'sizes'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        $selectedCategory = null;

        if ($request->filled('category')) {
            $selectedCategory = Category::query()
                ->active()
                ->where('slug', $request->string('category')->toString())
                ->first();

            if ($selectedCategory) {
                $categoryIds = $selectedCategory->children()
                    ->active()
                    ->pluck('id')
                    ->prepend($selectedCategory->id);

                $query->whereIn('category_id', $categoryIds);
            }
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        $sort = $request->string('sort')->toString();
        match ($sort) {
            'price_low' => $query->orderBy('price')->orderBy('name'),
            'price_high' => $query->orderByDesc('price')->orderBy('name'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->active()
            ->topLevel()
            ->with([
                'children' => fn ($query) => $query->active()->withCount([
                    'products' => fn ($query) => $query->active(),
                ]),
            ])
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $viewData = compact('products', 'categories', 'selectedCategory');

        if ($request->wantsJson()) {
            return response()->json([
                'header' => view('shop.partials.header', $viewData)->render(),
                'filters' => view('shop.partials.filters', $viewData)->render(),
                'results' => view('shop.partials.results', $viewData)->render(),
                'url' => $request->fullUrl(),
            ]);
        }

        return view('shop.index', $viewData);
    }

    /**
     * Lightweight product/category suggestions for the navbar search box.
     */
    public function suggest(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json(['products' => [], 'categories' => []]);
        }

        $products = Product::query()
            ->active()
            ->with('category')
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', '%'.$term.'%')
                    ->orWhere('description', 'like', '%'.$term.'%');
            })
            ->latest()
            ->take(8)
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'url' => route('shop.show', $product),
                'price' => number_format((float) $product->price, 2),
                'image' => $product->imageUrl(),
                'category' => $product->category?->name,
                'in_stock' => $product->stock > 0,
            ])
            ->values();

        $categories = Category::query()
            ->active()
            ->where('name', 'like', '%'.$term.'%')
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(4)
            ->get()
            ->map(fn (Category $category) => [
                'name' => $category->name,
                'url' => route('shop.index', ['category' => $category->slug]),
                'count' => $category->products_count,
            ])
            ->values();

        return response()->json([
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active || auth()->user()?->isAdmin(), 404);

        $viewed = collect((array) session('recently_viewed_products', []))
            ->map(fn ($id) => (int) $id)
            ->prepend((int) $product->getKey())
            ->filter()
            ->unique()
            ->take(12)
            ->values()
            ->all();
        session(['recently_viewed_products' => $viewed]);

        $product->load([
            'category.parent',
            'sizes',
            'reviews' => fn ($query) => $query->with('user')->latest(),
        ]);

        $reviewCount = $product->reviews->count();
        $averageRating = $reviewCount > 0 ? round((float) $product->reviews->avg('rating'), 1) : null;

        $userReview = null;
        $eligibleOrder = null;
        $canReview = false;

        if (auth()->check()) {
            $userReview = $product->reviews->firstWhere('user_id', auth()->id());

            if (! $userReview) {
                $eligibleOrder = Order::query()
                    ->where('user_id', auth()->id())
                    ->where('status', Order::STATUS_COMPLETED)
                    ->whereHas('items', fn ($query) => $query->where('product_id', $product->getKey()))
                    ->latest()
                    ->first();

                $canReview = (bool) $eligibleOrder;
            }
        }

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->with(['category', 'sizes'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $relatedProducts = $relatedProducts
                ->merge(
                    Product::query()
                        ->active()
                        ->whereKeyNot($product->getKey())
                        ->whereNotIn('id', $relatedProducts->pluck('id'))
                        ->with(['category', 'sizes'])
                        ->withAvg('reviews', 'rating')
                        ->withCount('reviews')
                        ->latest()
                        ->take(4 - $relatedProducts->count())
                        ->get()
                )
                ->take(4);
        }

        return view('shop.show', compact(
            'product',
            'relatedProducts',
            'averageRating',
            'reviewCount',
            'userReview',
            'eligibleOrder',
            'canReview',
        ));
    }

    public function category(Category $category): RedirectResponse
    {
        return redirect()->route('shop.index', ['category' => $category->slug]);
    }
}

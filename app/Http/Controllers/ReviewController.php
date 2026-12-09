<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:120'],
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $alreadyReviewed = Review::query()
            ->where('product_id', $product->getKey())
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        $eligibleOrder = Order::query()
            ->where('user_id', $request->user()->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->whereHas('items', fn ($query) => $query->where('product_id', $product->getKey()))
            ->latest()
            ->first();

        if (! $eligibleOrder) {
            return back()->with('error', 'You can review this product after an order containing it has been delivered.');
        }

        Review::create([
            'product_id' => $product->getKey(),
            'user_id' => $request->user()->id,
            'order_id' => $eligibleOrder->getKey(),
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('shop.show', $product)
            ->with('success', 'Thank you for your review!');
    }
}

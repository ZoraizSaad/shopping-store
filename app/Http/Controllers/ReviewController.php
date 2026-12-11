<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $alreadyReviewed = Review::query()
            ->where('product_id', $product->getKey())
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($alreadyReviewed) {
            return $this->error($request, 'You have already reviewed this product.');
        }

        $eligibleOrder = Order::query()
            ->where('user_id', $request->user()->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->whereHas('items', fn ($query) => $query->where('product_id', $product->getKey()))
            ->latest()
            ->first();

        if (! $eligibleOrder) {
            return $this->error($request, 'You can review this product after an order containing it has been delivered.');
        }

        $review = Review::create([
            'product_id' => $product->getKey(),
            'user_id' => $request->user()->id,
            'order_id' => $eligibleOrder->getKey(),
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
        ]);

        $message = 'Thank you for your review!';

        if ($request->wantsJson()) {
            $product->load(['reviews' => fn ($query) => $query->with('user')]);

            $reviewCount = $product->reviews->count();
            $averageRating = $reviewCount > 0
                ? round((float) $product->reviews->avg('rating'), 1)
                : null;

            $userReview = $review->load('user');

            return response()->json([
                'message' => $message,
                'reviewId' => $review->getKey(),
                'reviews' => view('shop.partials.reviews', [
                    'product' => $product,
                    'reviewCount' => $reviewCount,
                    'averageRating' => $averageRating,
                ])->render(),
                'panel' => view('shop.partials.review-form', [
                    'product' => $product,
                    'reviewCount' => $reviewCount,
                    'averageRating' => $averageRating,
                    'userReview' => $userReview,
                    'canReview' => false,
                    'eligibleOrder' => null,
                ])->render(),
                'ratingBadge' => view('shop.partials.rating-badge', [
                    'product' => $product,
                    'reviewCount' => $reviewCount,
                    'averageRating' => $averageRating,
                ])->render(),
            ]);
        }

        return redirect()
            ->route('shop.show', $product)
            ->with('success', $message);
    }

    private function error(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('error', $message);
    }
}

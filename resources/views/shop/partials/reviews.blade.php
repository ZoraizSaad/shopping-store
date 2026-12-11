<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Customer reviews</h2>
        <p class="mt-1 text-sm text-gray-500">
            Feedback from customers whose orders have been delivered.
        </p>
    </div>

    @if ($reviewCount > 0)
        <div class="flex items-center gap-3 rounded-xl border border-gray-100 bg-white px-4 py-3 shadow-sm">
            <p class="text-3xl font-bold text-gray-900">{{ number_format($averageRating, 1) }}</p>
            <div>
                <x-star-rating :rating="$averageRating" size="h-4 w-4" />
                <p class="mt-1 text-xs text-gray-400">
                    {{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}
                </p>
            </div>
        </div>
    @endif
</div>

@if ($product->reviews->isEmpty())
    <div class="mt-6 rounded-2xl border border-dashed border-gray-200 bg-white px-6 py-10 text-center shadow-sm">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-amber-50 text-amber-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.7 9.7 0 01-4-.86L3 20l1.3-3.9A7.6 7.6 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
        </div>
        <h3 class="mt-4 text-base font-semibold text-gray-800">No reviews yet</h3>
        <p class="mt-1 text-sm text-gray-500">
            Reviews are enabled after an order is delivered.
        </p>
    </div>
@else
    <div id="reviews-list" class="mt-6 space-y-4">
        @foreach ($product->reviews as $review)
            @include('shop.partials.review-card', ['review' => $review])
        @endforeach
    </div>
@endif

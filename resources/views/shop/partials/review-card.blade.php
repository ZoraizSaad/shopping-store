<article data-review-id="{{ $review->getKey() }}"
    class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition-shadow duration-500">
    <div class="flex items-start gap-3">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-bold text-amber-700">
            {{ strtoupper(substr($review->user?->name ?? 'C', 0, 1)) }}
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <p class="text-sm font-semibold text-gray-800">{{ $review->user?->name ?? 'Customer' }}</p>
                <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-[10px] font-semibold text-green-700">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                    </svg>
                    Verified purchase
                </span>
            </div>

            <div class="mt-1 flex flex-wrap items-center gap-2">
                <x-star-rating :rating="$review->rating" size="h-3.5 w-3.5" />
                <span class="text-xs text-gray-400">{{ $review->created_at->format('d M Y') }}</span>
            </div>

            @if ($review->title)
                <h3 class="mt-3 text-sm font-semibold text-gray-900">{{ $review->title }}</h3>
            @endif

            <p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $review->comment }}</p>
        </div>
    </div>
</article>

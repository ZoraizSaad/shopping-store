@props(['product', 'showAddToCart' => true])

@php
    $reviewCount = (int) ($product->reviews_count ?? 0);
    $rating = (float) ($product->reviews_avg_rating ?? 0);
@endphp

<article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

    <a href="{{ route('shop.show', $product) }}" class="relative block aspect-[4/3] overflow-hidden bg-amber-50">

        <x-product-image :product="$product" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />

        @if ($product->is_featured)
            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-amber-500 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white shadow-sm">
                Featured
            </span>
        @endif

        @unless ($product->inStock())
            <span class="absolute inset-0 flex items-center justify-center bg-gray-900/45 text-sm font-semibold uppercase tracking-wider text-white">
                Out of stock
            </span>
        @endunless

    </a>

    <div class="flex flex-1 flex-col p-5">

        @if ($product->category)
            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
                class="text-[11px] font-semibold uppercase tracking-wider text-amber-600 hover:text-amber-700">
                {{ $product->category->name }}
            </a>
        @endif

        <h3 class="mt-1.5 text-base font-semibold text-gray-800">
            <a href="{{ route('shop.show', $product) }}" class="hover:text-amber-700">
                {{ $product->name }}
            </a>
        </h3>

        <p class="mt-1 line-clamp-2 text-sm text-gray-500">
            {{ $product->description ?: 'A thoughtfully selected product from our collection.' }}
        </p>

        @if ($reviewCount > 0)
            <div class="mt-2 flex items-center gap-1.5">
                <x-star-rating :rating="$rating" size="h-3.5 w-3.5" />
                <span class="text-[11px] font-medium text-gray-400">
                    {{ number_format($rating, 1) }} ({{ $reviewCount }})
                </span>
            </div>
        @endif

        <div class="mt-auto flex items-end justify-between gap-3 pt-4">

            <div>
                <p class="text-lg font-bold text-gray-900">
                    Rs. {{ number_format($product->price, 2) }}
                </p>

                @if ($product->isLowStock())
                    <p class="text-xs font-medium text-amber-600">
                        Only {{ $product->stock }} left
                    </p>
                @endif
            </div>

            @if ($showAddToCart)
                <a href="{{ route('shop.show', $product) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                    View
                </a>
            @endif

        </div>

    </div>

</article>

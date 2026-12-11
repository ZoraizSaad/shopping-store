<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <div class="border-b border-gray-100 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-amber-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('shop.index') }}" class="hover:text-amber-600">Shop</a>
                    @if ($product->category)
                        <span>/</span>
                        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-amber-600">
                            {{ $product->category->name }}
                        </a>
                    @endif
                    <span>/</span>
                    <span class="text-gray-600">{{ $product->name }}</span>
                </nav>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

            <x-flash-message />

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1.02fr)_minmax(0,0.98fr)] lg:gap-14">

                {{-- Image --}}
                <div class="lg:sticky lg:top-24 lg:self-start">
                    <div class="overflow-hidden rounded-[2rem] border border-white bg-white p-3 shadow-xl shadow-gray-200/50 ring-1 ring-gray-100">
                        <div class="relative aspect-square w-full overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-amber-50 via-white to-amber-50">
                            <x-product-image :product="$product" class="h-full w-full object-cover" />

                            @if ($product->isLowStock())
                                <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-xs font-semibold text-amber-700 shadow-sm backdrop-blur">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    Only {{ $product->stock }} left
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Details --}}
                <div class="flex flex-col">

                    <div class="flex flex-wrap items-center gap-2">

                        @if ($product->category)
                            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
                                class="rounded-full border border-amber-100 bg-amber-50 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-amber-700 transition hover:border-amber-200 hover:bg-amber-100">
                                {{ $product->category->name }}
                            </a>
                        @endif

                        @if ($product->is_featured)
                            <span class="rounded-full bg-amber-500 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-white shadow-sm">
                                Featured
                            </span>
                        @endif

                        @if (! $product->is_active)
                            <span class="rounded-full bg-gray-200 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-600">
                                Hidden from shop
                            </span>
                        @endif

                    </div>

                    <h1 class="mt-5 max-w-xl text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl sm:leading-[1.12]">
                        {{ $product->name }}
                    </h1>

                    <div id="rating-badge" class="mt-4">
                        @include('shop.partials.rating-badge')
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-gray-200/80 py-5">

                        <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                            <p class="text-3xl font-bold tracking-tight text-slate-900">
                                Rs. {{ number_format($product->price, 2) }}
                            </p>
                            <span class="text-xs text-gray-400">Inclusive of all taxes</span>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @if ($product->inStock())
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    In stock
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                    Out of stock
                                </span>
                            @endif

                            @if ($product->isLowStock())
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-100">
                                    Low stock — only {{ $product->stock }} left
                                </span>
                            @endif
                        </div>

                    </div>

                    <p class="mt-5 whitespace-pre-line text-[15px] leading-7 text-gray-600">
                        {{ $product->description ?: 'A quality product from our curated collection.' }}
                    </p>

                    <div class="mt-6 rounded-2xl border border-gray-200/70 bg-white p-5 shadow-sm sm:p-6">

                        @if ($product->inStock())

                            @php
                                $defaultSizeId = $product->sizes->firstWhere(fn ($size) => $size->stock > 0)?->id;
                            @endphp

                            <form action="{{ route('cart.add', $product) }}" method="POST" data-add-to-cart class="space-y-4">

                                @csrf

                                @if ($product->sizes->isNotEmpty())
                                    <div>
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-500">Choose a size</span>
                                            <span class="text-[11px] text-gray-400">Required</span>
                                        </div>

                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($product->sizes as $size)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="size_id" value="{{ $size->id }}" class="peer sr-only"
                                                        @checked((string) old('size_id', $defaultSizeId) === (string) $size->id)
                                                        @disabled($size->stock < 1)>

                                                    <span class="flex min-w-[4.5rem] flex-col items-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm transition peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-800 peer-checked:ring-1 peer-checked:ring-amber-400 peer-disabled:cursor-not-allowed peer-disabled:opacity-45">
                                                        <span>{{ $size->name }}</span>
                                                        <span class="mt-0.5 text-[10px] font-medium {{ $size->stock > 0 && $size->stock < 15 ? 'text-amber-600' : 'text-gray-400' }}">
                                                            {{ $size->stock > 0 ? $size->stock.' left' : 'Sold out' }}
                                                        </span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-[8.5rem_minmax(0,1fr)_minmax(0,1fr)] sm:items-end">

                                    <div>
                                        <label for="quantity" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.12em] text-gray-500">
                                            Quantity
                                        </label>

                                        <div x-data="{ qty: {{ (int) old('quantity', 1) }}, max: {{ max(1, $product->stock) }} }"
                                            class="flex h-11 items-center rounded-xl border border-gray-200 bg-gray-50 p-1">
                                            <button type="button" @click="qty = Math.max(1, Number(qty) - 1)"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-lg font-medium text-gray-500 transition hover:bg-white hover:text-gray-900 hover:shadow-sm"
                                                aria-label="Decrease quantity">
                                                −
                                            </button>

                                            <input id="quantity" name="quantity" type="number" min="1" x-model.number="qty"
                                                :max="max" max="{{ max(1, $product->stock) }}" value="{{ old('quantity', 1) }}"
                                                class="w-full border-0 bg-transparent p-0 text-center text-sm font-semibold text-gray-900 focus:outline-none focus:ring-0">

                                            <button type="button" @click="qty = Math.min(max, Number(qty) + 1)"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-lg font-medium text-gray-500 transition hover:bg-white hover:text-gray-900 hover:shadow-sm"
                                                aria-label="Increase quantity">
                                                +
                                            </button>
                                        </div>
                                    </div>

                                    <button type="submit" name="buy_now" value="0"
                                        class="inline-flex h-11 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-gradient-to-b from-amber-400 to-amber-500 px-4 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-amber-600/30 transition hover:from-amber-500 hover:to-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 4.6A1 1 0 005.6 19H18M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                                        </svg>
                                        Add to cart
                                    </button>

                                    <button type="submit" name="buy_now" value="1"
                                        class="inline-flex h-11 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-700 focus:ring-offset-2">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M13 3l-1 7h5l-7 11 1-8H6l7-10z" />
                                        </svg>
                                        Buy now
                                    </button>

                                </div>

                            </form>

                            @if ($product->isLowStock())
                                <p class="mt-3 text-xs font-medium text-amber-600">
                                    Hurry — only {{ $product->stock }} left in stock.
                                </p>
                            @endif

                        @else

                            <div class="rounded-xl bg-gray-50 px-4 py-5 text-center">
                                <p class="text-sm font-semibold text-gray-700">This product is currently unavailable.</p>
                                <p class="mt-1 text-xs text-gray-500">Check back soon or browse similar products below.</p>
                            </div>

                        @endif

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">

                        <div class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white px-4 py-3.5 shadow-sm">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h11v9H3V7zm11 3h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Free delivery</p>
                                <p class="mt-0.5 text-[11px] text-gray-400">Orders over Rs. {{ number_format($freeDeliveryThreshold) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white px-4 py-3.5 shadow-sm">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Secure checkout</p>
                                <p class="mt-0.5 text-[11px] text-gray-400">Protected payments</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white px-4 py-3.5 shadow-sm">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M20 20v-6h-6M20 9a8 8 0 00-14-4M4 15a8 8 0 0014 4" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Easy returns</p>
                                <p class="mt-0.5 text-[11px] text-gray-400">Within 7 days</p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Reviews --}}
            <section id="reviews" class="mt-16 scroll-mt-24">

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">

                    <div id="reviews-panel">
                        @include('shop.partials.reviews')
                    </div>

                    <aside class="lg:sticky lg:top-24 lg:self-start">
                        <div id="review-panel">
                            @include('shop.partials.review-form')
                        </div>
                    </aside>

                </div>

            </section>

            {{-- Related --}}
            @if ($relatedProducts->isNotEmpty())

                <section class="mt-16">

                    <x-section-heading
                        title="You may also like"
                        subtitle="More products from the same collection."
                        :link="route('shop.index')"
                        link-label="Browse everything"
                    />

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($relatedProducts as $related)
                            <x-product-card :product="$related" />
                        @endforeach
                    </div>

                </section>

            @endif

        </div>

    </div>

</x-app-layout>

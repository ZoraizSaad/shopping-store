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

                    @if ($reviewCount > 0)
                        <a href="#reviews" class="mt-4 inline-flex w-fit items-center gap-2.5 rounded-full bg-white px-3 py-1.5 shadow-sm ring-1 ring-gray-100 transition hover:ring-amber-200">
                            <x-star-rating :rating="$averageRating" size="h-4 w-4" />
                            <span class="text-sm font-semibold text-gray-800">{{ number_format($averageRating, 1) }}</span>
                            <span class="text-xs font-medium text-gray-400">
                                {{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}
                            </span>
                        </a>
                    @else
                        <a href="#reviews" class="mt-4 inline-flex w-fit items-center gap-2 text-sm text-gray-400 hover:text-amber-700">
                            <x-star-rating :rating="0" size="h-4 w-4" />
                            No reviews yet — be the first
                        </a>
                    @endif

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

                            <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-4">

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

                    <div>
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
                            <div class="mt-6 space-y-4">
                                @foreach ($product->reviews as $review)
                                    <article class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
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
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <aside class="lg:sticky lg:top-24 lg:self-start">
                        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Write a review</h2>

                            @if ($userReview)

                                <div class="mt-4 rounded-xl bg-green-50 p-4">
                                    <p class="text-sm font-semibold text-green-800">Thanks for your review!</p>
                                    <p class="mt-1 text-xs text-green-700">
                                        You reviewed this product on {{ $userReview->created_at->format('d M Y') }}.
                                    </p>
                                </div>

                            @elseif ($canReview)

                                <p class="mt-2 text-xs text-gray-500">
                                    Your order {{ $eligibleOrder->order_number }} was delivered. Share your experience with other shoppers.
                                </p>

                                <form action="{{ route('reviews.store', $product) }}" method="POST" class="mt-4 space-y-4">

                                    @csrf

                                    <div>
                                        <label for="rating" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Rating</label>
                                        <select id="rating" name="rating" required
                                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                            @for ($rating = 5; $rating >= 1; $rating--)
                                                <option value="{{ $rating }}" @selected((string) old('rating', 5) === (string) $rating)>
                                                    {{ $rating }} {{ \Illuminate\Support\Str::plural('star', $rating) }}
                                                </option>
                                            @endfor
                                        </select>
                                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                                    </div>

                                    <div>
                                        <label for="title" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Title (optional)</label>
                                        <input id="title" name="title" type="text" maxlength="120" value="{{ old('title') }}"
                                            placeholder="Summarise your experience"
                                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                    </div>

                                    <div>
                                        <label for="comment" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Review</label>
                                        <textarea id="comment" name="comment" rows="4" required minlength="5" maxlength="2000"
                                            placeholder="What did you like about this product?"
                                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">{{ old('comment') }}</textarea>
                                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                                    </div>

                                    <x-primary-button class="w-full">Submit review</x-primary-button>

                                </form>

                            @elseif (auth()->check())

                                <div class="mt-4 rounded-xl bg-gray-50 p-4">
                                    <p class="text-sm font-semibold text-gray-700">Reviews open after delivery</p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Once an order containing this product is marked delivered, you can share a review here.
                                    </p>
                                </div>

                            @else

                                <div class="mt-4">
                                    <p class="text-sm text-gray-500">
                                        Log in with the account you used to order this product to leave a review.
                                    </p>

                                    <x-primary-button :href="route('login')" class="mt-4 w-full">
                                        Log in to review
                                    </x-primary-button>
                                </div>

                            @endif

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

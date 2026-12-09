<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Amber Store') }} — Quality finds, delivered</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-gray-900 antialiased">

        <div class="flex min-h-screen flex-col">

            <x-site-navbar />

            <main class="flex-1">

                {{-- Hero --}}
                <section class="relative overflow-hidden bg-amber-50">

                    <div class="absolute inset-0">

                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=2000&q=80"
                            alt=""
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none';">

                        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/95 to-white/40"></div>

                    </div>

                    <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-amber-300/60 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 right-0 h-96 w-96 rounded-full bg-amber-400/40 blur-3xl"></div>

                    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">

                        <div class="max-w-2xl">

                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-amber-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                New arrivals just landed
                            </span>

                            <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                                Shop the latest.
                                <span class="block text-amber-600">Love what you find.</span>
                            </h1>

                            <p class="mt-6 max-w-xl text-lg text-gray-600">
                                Discover quality products at prices you'll love — from everyday essentials to fresh finds, all in one place.
                            </p>

                            <div class="mt-9 flex flex-wrap items-center gap-4">

                                <x-primary-button :href="route('shop.index')">
                                    Shop Now
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                                    </svg>
                                </x-primary-button>

                                @guest
                                    <a href="{{ route('register') }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-semibold tracking-wide text-gray-700 shadow-sm transition duration-200 ease-out hover:bg-gray-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                                        Create an account
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-semibold tracking-wide text-gray-700 shadow-sm transition duration-200 ease-out hover:bg-gray-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                                        Go to Dashboard
                                    </a>
                                @endguest

                            </div>

                            <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-gray-600">

                                <span class="inline-flex items-center gap-2">
                                    <svg class="h-4 w-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h11v9H3V7zm11 3h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
                                    </svg>
                                    Free delivery over Rs. 5,000
                                </span>

                                <span class="inline-flex items-center gap-2">
                                    <svg class="h-4 w-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" />
                                    </svg>
                                    Secure checkout
                                </span>

                                <span class="inline-flex items-center gap-2">
                                    <svg class="h-4 w-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M20 20v-6h-6M20 9a8 8 0 00-14-4M4 15a8 8 0 0014 4" />
                                    </svg>
                                    Easy returns
                                </span>

                            </div>

                        </div>

                    </div>

                </section>

                {{-- Categories --}}
                <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">

                    <x-section-heading
                        title="Shop by category"
                        subtitle="Explore our most popular departments and find what you need."
                        :link="route('shop.index')"
                        link-label="Browse all products"
                    />

                    @if ($categories->isNotEmpty())

                        <div class="mt-6 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

                            @foreach ($categories as $category)

                                @php
                                    $totalProducts = $category->products_count + $category->children->sum('products_count');
                                @endphp

                                <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                                    class="group flex w-28 shrink-0 snap-start flex-col overflow-hidden rounded-xl border border-gray-100 bg-white p-2 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md sm:w-32">

                                    <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-amber-50">

                                        @if ($category->imageUrl())
                                            <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}"
                                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                                loading="lazy"
                                                onerror="this.style.display='none';">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-amber-100 to-amber-50">
                                                <span class="text-2xl font-black text-amber-400">
                                                    {{ strtoupper(substr($category->name, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif

                                        <span class="absolute right-1.5 top-1.5 rounded-full bg-white/95 px-1.5 py-0.5 text-[9px] font-bold text-gray-600 shadow-sm backdrop-blur">
                                            {{ $totalProducts }}
                                        </span>

                                    </div>

                                    <div class="px-0.5 pb-0.5 pt-2 text-center">

                                        <h3 class="truncate text-xs font-semibold text-gray-800 transition group-hover:text-amber-700">
                                            {{ $category->name }}
                                        </h3>

                                        <p class="mt-0.5 text-[10px] font-medium text-gray-400">
                                            {{ $totalProducts }} {{ \Illuminate\Support\Str::plural('item', $totalProducts) }}
                                        </p>

                                    </div>

                                </a>

                            @endforeach

                        </div>

                    @else

                        <x-empty-state>
                            <h3 class="mt-4 text-lg font-semibold text-gray-700">Categories are on the way</h3>
                            <p class="mt-1 text-sm text-gray-500">An administrator can add categories from the admin dashboard.</p>
                        </x-empty-state>

                    @endif

                </section>

                {{-- Featured --}}
                <section class="bg-gradient-to-b from-amber-50/70 to-white">
                    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">

                        <x-section-heading
                            title="Featured products"
                            subtitle="Hand-picked favourites our customers keep coming back to."
                            :link="route('shop.index', ['featured' => 1])"
                            link-label="See all featured"
                        />

                        @if ($featuredProducts->isNotEmpty())

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                                @foreach ($featuredProducts as $product)
                                    <x-product-card :product="$product" />
                                @endforeach

                            </div>

                        @else

                            <x-empty-state>
                                <h3 class="mt-4 text-lg font-semibold text-gray-700">No featured products yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Featured products will appear here once an admin marks them as featured.</p>
                                <x-primary-button :href="route('shop.index')" class="mt-5">Browse the shop</x-primary-button>
                            </x-empty-state>

                        @endif

                    </div>
                </section>

                {{-- Promo --}}
                <section class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">

                    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-stone-950 px-6 py-10 shadow-2xl shadow-slate-900/10 ring-1 ring-white/10 sm:px-10 lg:px-14">

                        <div class="pointer-events-none absolute -right-10 -top-20 h-56 w-56 rounded-full bg-amber-400/10 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-amber-500/[0.07] blur-3xl"></div>
                        <div class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-amber-200/30 to-transparent"></div>

                        <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">

                            <div class="max-w-2xl">
                                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-amber-300">
                                    <span class="h-px w-6 bg-amber-400/70"></span>
                                    This week only
                                </span>
                                <h2 class="mt-2 text-2xl font-bold text-white sm:text-3xl">Free delivery on orders over Rs. 5,000</h2>
                                <p class="mt-2 text-sm text-gray-300">Stock up on your favourites and we'll take care of the shipping.</p>
                            </div>

                            <x-primary-button :href="route('shop.index')" class="shrink-0">
                                Start shopping
                            </x-primary-button>

                        </div>

                    </div>

                </section>

                {{-- Latest --}}
                <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">

                    <x-section-heading
                        title="New arrivals"
                        subtitle="The newest products added to the store."
                        :link="route('shop.index', ['sort' => 'latest'])"
                        link-label="Shop new arrivals"
                    />

                    @if ($latestProducts->isNotEmpty())

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                            @foreach ($latestProducts->take(4) as $product)
                                <x-product-card :product="$product" />
                            @endforeach

                        </div>

                    @else

                        <x-empty-state>
                            <h3 class="mt-4 text-lg font-semibold text-gray-700">The shelves are being stocked</h3>
                            <p class="mt-1 text-sm text-gray-500">Check back soon — new products are added regularly.</p>
                        </x-empty-state>

                    @endif

                </section>

                {{-- Trust --}}
                <section class="border-t border-gray-100 bg-gray-50">

                    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h11v9H3V7zm11 3h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-sm font-semibold text-gray-800">Fast delivery</h3>
                                <p class="mt-2 text-sm text-gray-500">Get your order delivered quickly and safely.</p>
                            </div>

                            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-sm font-semibold text-gray-800">Secure checkout</h3>
                                <p class="mt-2 text-sm text-gray-500">Your account and data are always protected.</p>
                            </div>

                            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M20 20v-6h-6M20 9a8 8 0 00-14-4M4 15a8 8 0 0014 4" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-sm font-semibold text-gray-800">Easy returns</h3>
                                <p class="mt-2 text-sm text-gray-500">Changed your mind? Returns are simple.</p>
                            </div>

                        </div>

                    </div>

                </section>

            </main>

            <x-site-footer />

        </div>

    </body>
</html>

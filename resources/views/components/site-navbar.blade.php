<header x-data="{ open: false, cats: false }" class="sticky top-0 z-40 border-b border-gray-100 bg-white/95 backdrop-blur">

    <div class="bg-gray-900 text-white">
        <div class="mx-auto flex h-9 max-w-7xl items-center justify-center gap-2 px-4 text-center text-[11px] font-medium tracking-wide sm:px-6 lg:px-8">
            <svg class="h-3.5 w-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h11v9H3V7zm11 3h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
            </svg>
            Free delivery on orders over Rs. {{ number_format($freeDeliveryThreshold) }} — easy returns within 7 days
        </div>
    </div>

    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">

            <x-application-logo class="h-9 w-auto" />

            <span class="text-sm font-bold uppercase tracking-[0.18em] text-gray-900">
                {{ config('app.name') }}
            </span>

        </a>

        {{-- Desktop links --}}
        <nav class="hidden items-center gap-6 lg:flex">

            <a href="{{ route('home') }}"
                class="text-sm font-medium {{ request()->routeIs('home') ? 'text-amber-600' : 'text-gray-600 hover:text-gray-900' }}">
                Home
            </a>

            <a href="{{ route('shop.index') }}"
                class="text-sm font-medium {{ request()->routeIs('shop.*') ? 'text-amber-600' : 'text-gray-600 hover:text-gray-900' }}">
                Shop
            </a>

            <div class="relative" @mouseleave="cats = false">

                <button type="button" @click="cats = !cats" @mouseenter="cats = true"
                    class="inline-flex items-center gap-1.5 text-sm font-medium {{ request()->routeIs('categories.*') ? 'text-amber-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Categories
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="cats" x-cloak x-transition.opacity
                    class="absolute left-0 top-full z-50 mt-3 w-[34rem] rounded-2xl border border-gray-100 bg-white p-5 shadow-xl">

                    @if ($navCategories->isNotEmpty())
                        <div class="grid grid-cols-2 gap-x-6 gap-y-4">
                            @foreach ($navCategories as $navCategory)
                                <div>
                                    <a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}"
                                        class="text-sm font-semibold text-gray-900 hover:text-amber-600">
                                        {{ $navCategory->name }}
                                    </a>

                                    @if ($navCategory->children->isNotEmpty())
                                        <ul class="mt-1.5 space-y-1">
                                            @foreach ($navCategory->children as $child)
                                                <li>
                                                    <a href="{{ route('shop.index', ['category' => $child->slug]) }}"
                                                        class="text-xs text-gray-500 hover:text-amber-600">
                                                        {{ $child->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">Categories will appear here soon.</p>
                    @endif

                </div>
            </div>

            @auth

                <a href="{{ route('dashboard') }}"
                    class="text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-amber-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Dashboard
                </a>

                @unless (Auth::user()->isAdmin())
                    <a href="{{ route('orders.index') }}"
                        class="text-sm font-medium {{ request()->routeIs('orders.*') ? 'text-amber-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Orders
                    </a>
                @endunless

            @endauth

        </nav>

        {{-- Search --}}
        <form action="{{ route('shop.index') }}" method="GET" class="hidden max-w-sm flex-1 items-center md:flex">

            <label for="navbar-search" class="sr-only">Search products</label>

            <div class="relative w-full">

                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                </svg>

                <input id="navbar-search" type="search" name="q" value="{{ request('q') }}"
                    placeholder="Search products…"
                    class="w-full rounded-full border border-gray-200 bg-gray-50 py-2 pl-10 pr-4 text-sm text-gray-700 placeholder:text-gray-400 focus:border-amber-400 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-400">

            </div>

        </form>

        {{-- Desktop actions --}}
        <div class="hidden shrink-0 items-center gap-4 lg:flex">

            <a href="{{ route('cart.index') }}"
                class="relative inline-flex items-center gap-2 rounded-full border border-gray-200 px-3.5 py-2 text-sm font-medium text-gray-700 transition hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 4.6A1 1 0 005.6 19H18M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                </svg>

                Cart

                @if (($cartCount ?? 0) > 0)
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-500 px-1.5 text-[11px] font-bold text-white">
                        {{ $cartCount }}
                    </span>
                @endif

            </a>

            @guest

                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                    Log in
                </a>

                <x-primary-button :href="route('register')">
                    Get Started
                </x-primary-button>

            @else

                <div class="flex items-center gap-2.5">

                    <x-avatar :name="Auth::user()->name" />

                    <span class="max-w-[8rem] truncate text-sm font-medium text-gray-700">
                        {{ Auth::user()->name }}
                    </span>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Log out
                    </button>

                </form>

            @endguest

        </div>

        {{-- Mobile actions --}}
        <div class="flex items-center gap-2 lg:hidden">

            <a href="{{ route('cart.index') }}" class="relative rounded-lg p-2 text-gray-600 hover:bg-gray-100" aria-label="Cart">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 4.6A1 1 0 005.6 19H18M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                </svg>

                @if (($cartCount ?? 0) > 0)
                    <span class="absolute -right-0.5 -top-0.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-500 px-1 text-[10px] font-bold text-white">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            <button @click="open = !open"
                class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900"
                aria-label="Toggle navigation">

                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                </svg>

            </button>

        </div>

    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak class="border-t border-gray-100 bg-white lg:hidden">

        <nav class="space-y-1 px-4 py-4">

            <form action="{{ route('shop.index') }}" method="GET" class="pb-2">
                <label for="mobile-search" class="sr-only">Search products</label>
                <input id="mobile-search" type="search" name="q" value="{{ request('q') }}"
                    placeholder="Search products…"
                    class="w-full rounded-full border border-gray-200 bg-gray-50 px-4 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400">
            </form>

            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Home
            </a>

            <a href="{{ route('shop.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Shop
            </a>

            @foreach ($navCategories as $navCategory)
                <div class="px-3 py-1">
                    <a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}"
                        class="text-sm font-semibold text-gray-800">
                        {{ $navCategory->name }}
                    </a>

                    @if ($navCategory->children->isNotEmpty())
                        <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 pl-1">
                            @foreach ($navCategory->children as $child)
                                <a href="{{ route('shop.index', ['category' => $child->slug]) }}"
                                    class="text-xs text-gray-500">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            @auth

                <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Dashboard
                </a>

                @unless (Auth::user()->isAdmin())
                    <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Orders
                    </a>
                @endunless

                <a href="{{ route('profile.show') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf

                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                        Log out
                    </button>

                </form>

            @else

                <div class="flex flex-col gap-2 pt-2">

                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Log in
                    </a>

                    <x-primary-button :href="route('register')">
                        Get Started
                    </x-primary-button>

                </div>

            @endauth

        </nav>

    </div>

</header>

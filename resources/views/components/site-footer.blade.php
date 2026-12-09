<footer class="border-t border-gray-100 bg-white">

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">

            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <x-application-logo class="h-9 w-auto" />
                    <span class="text-sm font-bold uppercase tracking-[0.18em] text-gray-900">
                        {{ config('app.name') }}
                    </span>
                </a>

                <p class="mt-4 max-w-xs text-sm leading-6 text-gray-500">
                    Quality products, honest prices and a shopping experience built around you.
                </p>

                <div class="mt-5 flex items-center gap-3 text-gray-400">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.9 5.3a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </span>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h2.2a1 1 0 011 .8l1 4a1 1 0 01-.5 1L7 10a12 12 0 006 6l1.2-1.7a1 1 0 011-.5l4 1a1 1 0 01.8 1V19a2 2 0 01-2 2A16 16 0 013 5z" />
                        </svg>
                    </span>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-900">Shop</h3>

                <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-amber-600">All products</a></li>
                    <li><a href="{{ route('shop.index', ['featured' => 1]) }}" class="hover:text-amber-600">Featured products</a></li>
                    <li><a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="hover:text-amber-600">New arrivals</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-amber-600">Your cart</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-900">Categories</h3>

                <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                    @forelse (($footerCategories ?? collect()) as $footerCategory)
                        <li>
                            <a href="{{ route('shop.index', ['category' => $footerCategory->slug]) }}" class="hover:text-amber-600">
                                {{ $footerCategory->name }}
                            </a>
                        </li>
                    @empty
                        <li class="text-gray-400">Coming soon</li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-900">Account</h3>

                <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-amber-600">Dashboard</a></li>
                        <li><a href="{{ route('orders.index') }}" class="hover:text-amber-600">My orders</a></li>
                        <li><a href="{{ route('profile.show') }}" class="hover:text-amber-600">Profile</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-amber-600">Log in</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-amber-600">Create an account</a></li>
                    @endauth
                </ul>
            </div>

        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-gray-100 pt-6 sm:flex-row">

            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>

            <p class="text-xs text-gray-400">
                Secure payments · Cash on delivery · 7-day returns
            </p>

        </div>

    </div>

</footer>

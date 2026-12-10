<!-- Mobile overlay -->
<div x-show="sidebarOpen"
    x-cloak
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden"></div>

<!-- Sidebar -->
<aside
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-gray-900 text-gray-300 transition-transform duration-200 ease-in-out lg:translate-x-0"
    :class="{ '-translate-x-full': ! sidebarOpen }">

    <!-- Brand -->
    <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-gray-800 px-5">

        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="h-9 w-auto" />

            <span class="text-sm font-semibold uppercase tracking-wider text-gray-100">
                {{ config('app.name') }}
            </span>
        </a>

        <!-- Close button (mobile) -->
        <button @click="sidebarOpen = false"
            class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-800 hover:text-white lg:hidden"
            aria-label="Close sidebar">

            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>

        </button>

    </div>

    <!-- Navigation -->
    <nav class="sidebar-scroll flex-1 space-y-1 overflow-y-auto px-3 py-6">

        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
            Menu
        </p>

        <a href="{{ route('dashboard') }}"
            class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10" />
            </svg>

            Dashboard

        </a>

        <a href="{{ route('products.index') }}"
            class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('products.index', 'products.edit') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>

            Products

        </a>

        @if (! Auth::user()->isAdmin())

            <a href="{{ route('profile.show') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>

                Profile

            </a>

        @endif

        @if (Auth::user()->isAdmin())

            <p class="mt-6 mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                Admin
            </p>

            <a href="{{ route('admin.categories.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h7" />
                </svg>

                Categories

            </a>

            <a href="{{ route('admin.delivery-cities.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.delivery-cities.*') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0-7h4l4 4v3h-8V9z" />
                </svg>

                Delivery fees

            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="group flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <span class="flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>

                    Orders
                </span>

                @if (($pendingOrderCount ?? 0) > 0)
                    <span class="rounded-full bg-amber-500 px-1.5 py-0.5 text-[10px] font-bold text-white">
                        {{ $pendingOrderCount }}
                    </span>
                @endif

            </a>

            <a href="{{ route('products.create') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('products.create') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4" />
                </svg>

                Add Product

            </a>

            <a href="{{ route('users.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('users.*') ? 'bg-gray-800 text-amber-400' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                </svg>

                User Management

            </a>

            <a href="{{ route('shop.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition hover:bg-gray-800 hover:text-white">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 7h11v9H3V7zm11 3h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
                </svg>

                Storefront

            </a>

        @endif

    </nav>

    <!-- User -->
    <div class="shrink-0 border-t border-gray-800 p-4">

        <div class="flex items-center gap-3">

            <x-avatar :name="Auth::user()->name" />

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium text-gray-100">
                    {{ Auth::user()->name }}
                </p>

                <p class="truncate text-xs text-gray-500">
                    {{ Auth::user()->email }}
                </p>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf

            <button type="submit"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-800 hover:text-white">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>

                Log out

            </button>
        </form>

    </div>

</aside>

<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                    <p class="mt-2 text-gray-500">
                        Welcome back, {{ Auth::user()->name }}. Here is what is happening in your store.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-secondary-button :href="route('shop.index')">View storefront</x-secondary-button>

                    @if (Auth::user()->isAdmin())
                        <x-primary-button :href="route('products.create')">+ Add product</x-primary-button>
                    @endif
                </div>
            </div>

            <x-flash-message />

            @if (Auth::user()->isAdmin())

                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Products</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $productCount }}</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Categories</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $categoryCount }}</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Orders</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $orderCount }}</p>
                        <p class="mt-1 text-xs font-medium text-amber-600">{{ $pendingOrderCount }} pending</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Revenue</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-3.3 0-6 1.3-6 3s2.7 3 6 3 6 1.3 6 3-2.7 3-6 3m0-12V4m0 16v-2" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">Rs. {{ number_format($revenue, 0) }}</p>
                    </div>

                </div>

                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <a href="{{ route('admin.categories.create') }}"
                        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-sm font-semibold text-gray-800">+ Add category</p>
                        <p class="mt-1 text-xs text-gray-500">Create a category or subcategory.</p>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-sm font-semibold text-gray-800">Review orders</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $pendingOrderCount }} orders need attention.</p>
                    </a>

                    <a href="{{ route('users.index') }}"
                        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-sm font-semibold text-gray-800">Manage users</p>
                        <p class="mt-1 text-xs text-gray-500">View registered customer accounts.</p>
                    </a>
                </div>

            @else

                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">My orders</p>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $myOrderCount }}</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Products available</p>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $productCount }}</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Categories</p>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $categoryCount }}</p>
                    </div>

                </div>

            @endif

            <div class="grid grid-cols-1 gap-6 {{ Auth::user()->isAdmin() ? 'lg:grid-cols-2' : '' }}">

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-800">Recent products</h2>

                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                View all
                            </a>
                        @else
                            <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                Shop all
                            </a>
                        @endif
                    </div>

                    <ul class="divide-y divide-gray-100">

                        @forelse ($recentProducts as $product)

                            <li class="flex items-center gap-3 px-6 py-3.5">

                                <div class="h-11 w-11 shrink-0 overflow-hidden rounded-lg bg-amber-50">
                                    <x-product-image :product="$product" class="h-full w-full object-cover" />
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-800">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $product->category?->name ?? 'Uncategorised' }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-bold text-gray-800">Rs. {{ number_format($product->price, 2) }}</p>
                                    <p class="text-xs {{ $product->stock > 0 ? 'text-gray-400' : 'text-red-500' }}">
                                        {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
                                    </p>
                                </div>

                            </li>

                        @empty

                            <li class="px-6 py-10 text-center text-sm text-gray-500">
                                No products yet.
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('products.create') }}" class="font-semibold text-amber-700">Add your first product</a>.
                                @endif
                            </li>

                        @endforelse

                    </ul>

                </div>

                @if (Auth::user()->isAdmin())

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                            <h2 class="text-lg font-semibold text-gray-800">Recent orders</h2>
                            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                View all
                            </a>
                        </div>

                        <ul class="divide-y divide-gray-100">

                            @forelse ($recentOrders as $order)

                                <li class="flex items-center gap-3 px-6 py-3.5">
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="block truncate text-sm font-semibold text-gray-800 hover:text-amber-700">
                                            {{ $order->order_number }}
                                        </a>
                                        <p class="truncate text-xs text-gray-500">
                                            {{ $order->customer_name }} · {{ $order->created_at->format('d M') }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-gray-800">Rs. {{ number_format($order->total, 2) }}</p>
                                        <x-status-badge :order="$order" class="mt-0.5" />
                                    </div>
                                </li>

                            @empty

                                <li class="px-6 py-10 text-center text-sm text-gray-500">
                                    No orders yet. Orders will appear here after checkout.
                                </li>

                            @endforelse

                        </ul>

                    </div>

                @else

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                            <h2 class="text-lg font-semibold text-gray-800">My recent orders</h2>
                            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                View all
                            </a>
                        </div>

                        <ul class="divide-y divide-gray-100">

                            @forelse ($myOrders as $order)

                                <li class="flex items-center gap-3 px-6 py-3.5">
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="block truncate text-sm font-semibold text-gray-800 hover:text-amber-700">
                                            {{ $order->order_number }}
                                        </a>
                                        <p class="text-xs text-gray-500">
                                            {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}
                                            · {{ $order->created_at->format('d M Y') }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-gray-800">Rs. {{ number_format($order->total, 2) }}</p>
                                        <x-status-badge :order="$order" class="mt-0.5" />
                                    </div>
                                </li>

                            @empty

                                <li class="px-6 py-10 text-center text-sm text-gray-500">
                                    You haven't placed an order yet.
                                    <a href="{{ route('shop.index') }}" class="font-semibold text-amber-700">Start shopping</a>.
                                </li>

                            @endforelse

                        </ul>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>

<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <div class="border-b border-gray-100 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

                <nav class="flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-amber-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('dashboard') }}" class="hover:text-amber-600">Dashboard</a>
                    <span>/</span>
                    <span class="text-gray-600">Orders</span>
                </nav>

                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">My orders</h1>
                        <p class="mt-2 text-sm text-gray-500">Track your purchases and revisit your favourites.</p>
                    </div>

                    <x-primary-button :href="route('shop.index')">Continue shopping</x-primary-button>
                </div>

            </div>
        </div>

        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

            <x-flash-message />

            @if ($orders->isEmpty())

                <x-empty-state icon="order">
                    <h3 class="mt-4 text-lg font-semibold text-gray-700">No orders yet</h3>
                    <p class="mt-1 text-sm text-gray-500">When you place an order it will appear here.</p>
                    <x-primary-button :href="route('shop.index')" class="mt-5">Browse products</x-primary-button>
                </x-empty-state>

            @else

                <div class="space-y-4">

                    @foreach ($orders as $order)

                        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md">

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-sm font-bold text-gray-900">{{ $order->order_number }}</h2>
                                        <x-status-badge :order="$order" />
                                    </div>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Placed {{ $order->created_at->format('d M Y, h:i A') }}
                                        · {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-4 sm:justify-end">

                                    <div class="text-right">
                                        <p class="text-xs text-gray-400">Total</p>
                                        <p class="text-base font-bold text-gray-900">Rs. {{ number_format($order->total, 2) }}</p>
                                    </div>

                                    <x-secondary-button :href="route('orders.show', $order)">
                                        View order
                                    </x-secondary-button>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-8">
                    {{ $orders->links() }}
                </div>

            @endif

        </div>

    </div>

</x-app-layout>

<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Orders</h1>
                    <p class="mt-2 text-gray-500">Track customer orders and update their status.</p>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white px-5 py-3 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Awaiting action</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $pendingCount }}</p>
                </div>
            </div>

            <x-flash-message />

            <div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex flex-wrap gap-2">

                    <a href="{{ route('admin.orders.index', array_filter(['q' => request('q')])) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ ! request('status') ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50' }}">
                        All ({{ $orderCount }})
                    </a>

                    @foreach ($statuses as $status)
                        @php
                            $count = \App\Models\Order::where('status', $status)->count();
                        @endphp

                        <a href="{{ route('admin.orders.index', array_filter(['status' => $status, 'q' => request('q')])) }}"
                            class="rounded-full px-3.5 py-1.5 text-xs font-semibold capitalize {{ request('status') === $status ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50' }}">
                            {{ $status }} ({{ $count }})
                        </a>
                    @endforeach

                </div>

                <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">

                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif

                    <label for="order-search" class="sr-only">Search orders</label>

                    <input id="order-search" type="search" name="q" value="{{ request('q') }}"
                        placeholder="Order number, name or email…"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400 lg:w-64">

                    <x-secondary-button>Search</x-secondary-button>

                </form>

            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-sm text-gray-600">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Order</th>
                                <th class="px-6 py-4 font-semibold">Customer</th>
                                <th class="px-6 py-4 font-semibold">Items</th>
                                <th class="px-6 py-4 font-semibold">Total</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Placed</th>
                                <th class="px-6 py-4 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($orders as $order)

                                <tr class="transition hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-gray-800">{{ $order->order_number }}</p>
                                        <p class="text-xs text-gray-400">{{ ucfirst($order->payment_method) }}</p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-gray-700">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $order->email }}</p>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $order->items_count }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                        Rs. {{ number_format($order->total, 2) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <x-status-badge :order="$order" />
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $order->created_at->format('d M Y') }}
                                        <span class="block text-xs text-gray-400">{{ $order->created_at->format('h:i A') }}</span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <x-secondary-button :href="route('admin.orders.show', $order)" class="!px-3 !py-1.5 !text-[11px]">
                                            View
                                        </x-secondary-button>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-400">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>

                                        <h3 class="mt-3 text-lg font-semibold text-gray-700">No orders found</h3>
                                        <p class="mt-1 text-sm text-gray-500">Orders will appear here when customers check out.</p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if ($orders->hasPages())
                    <div class="border-t border-gray-100 px-6 py-4">
                        {{ $orders->links() }}
                    </div>
                @endif

            </div>

        </div>

    </div>

</x-app-layout>

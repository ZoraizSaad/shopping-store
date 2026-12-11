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

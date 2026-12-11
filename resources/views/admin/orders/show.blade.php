<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
                    </svg>
                    Back to orders
                </a>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-3xl font-bold text-gray-800">{{ $order->order_number }}</h1>
                            <span id="order-status-badge-header">
                                <x-status-badge :order="$order" />
                            </span>
                        </div>
                        <p class="mt-2 text-gray-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
                    </div>

                    <p class="text-2xl font-bold text-gray-900">Rs. {{ number_format($order->total, 2) }}</p>
                </div>
            </div>

            <x-flash-message />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_21rem]">

                <div class="space-y-6">

                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-6 py-4">
                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Items</h2>
                        </div>

                        <ul class="divide-y divide-gray-100">

                            @foreach ($order->items as $item)

                                <li class="flex items-center gap-4 px-6 py-4">

                                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-amber-50">
                                        @if ($item->imageUrl())
                                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->product_name }}"
                                                class="h-full w-full object-cover" loading="lazy"
                                                onerror="this.onerror=null;this.src='{{ asset('images/placeholder-product.svg') }}';">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-amber-300">
                                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-gray-800">{{ $item->product_name }}</p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            @if ($item->size)
                                                Size {{ $item->size }} ·
                                            @endif
                                            Rs. {{ number_format($item->price, 2) }} × {{ $item->quantity }}
                                        </p>
                                    </div>

                                    <p class="text-sm font-bold text-gray-900">Rs. {{ number_format($item->line_total, 2) }}</p>

                                </li>

                            @endforeach

                        </ul>

                    </section>

                    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Update status</h2>

                        <form action="{{ route('admin.orders.status', $order) }}" method="POST" data-admin-order-status class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">

                            @csrf
                            @method('PATCH')

                            <div class="flex-1">
                                <x-input-label for="status" value="Order status" />
                                <select id="status" name="status"
                                    class="mt-2 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <x-primary-button>Update order</x-primary-button>

                        </form>

                    </section>

                </div>

                <aside class="space-y-6">

                    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Summary</h2>

                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-gray-500">Subtotal</dt>
                                <dd class="font-semibold text-gray-800">Rs. {{ number_format($order->subtotal, 2) }}</dd>
                            </div>

                            <div class="flex items-center justify-between">
                                <dt class="text-gray-500">Delivery</dt>
                                <dd class="font-semibold text-gray-800">
                                    {{ (float) $order->shipping > 0 ? 'Rs. '.number_format($order->shipping, 2) : 'Free' }}
                                </dd>
                            </div>

                            <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                                <dt class="text-base font-bold text-gray-900">Total</dt>
                                <dd class="text-base font-bold text-gray-900">Rs. {{ number_format($order->total, 2) }}</dd>
                            </div>
                        </dl>

                        <p class="mt-4 rounded-xl bg-gray-50 p-3 text-xs text-gray-500">
                            Payment: <span class="font-semibold text-gray-700">{{ $order->payment_method === 'cod' ? 'Cash on delivery' : ucfirst($order->payment_method) }}</span>
                        </p>

                    </section>

                    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Customer</h2>

                        <div class="mt-3 space-y-1 text-sm text-gray-600">
                            <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                            <p>{{ $order->phone }}</p>
                            <p class="break-words">{{ $order->email }}</p>
                            <p class="pt-2">{{ $order->address }}</p>
                            @if ($order->city)
                                <p>{{ $order->city }}</p>
                            @endif
                        </div>

                        @if ($order->user)
                            <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-400">
                                Registered account: {{ $order->user->name }}
                            </p>
                        @endif

                        @if ($order->notes)
                            <div class="mt-4 rounded-xl bg-amber-50 p-3 text-xs text-amber-800">
                                <span class="font-semibold">Notes:</span> {{ $order->notes }}
                            </div>
                        @endif

                    </section>

                </aside>

            </div>

        </div>

    </div>

</x-app-layout>

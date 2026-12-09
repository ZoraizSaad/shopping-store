<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <div class="border-b border-gray-100 bg-white">
            <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">

                <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-amber-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('orders.index') }}" class="hover:text-amber-600">Orders</a>
                    <span>/</span>
                    <span class="text-gray-600">{{ $order->order_number }}</span>
                </nav>

                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $order->order_number }}</h1>
                            <x-status-badge :order="$order" />
                        </div>

                        <p class="mt-2 text-sm text-gray-500">
                            Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <x-secondary-button :href="route('orders.index')">Back to orders</x-secondary-button>
                </div>

            </div>
        </div>

        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">

                <div class="space-y-6">

                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-5 py-4">
                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Items ordered</h2>
                        </div>

                        <ul class="divide-y divide-gray-100">

                            @foreach ($order->items as $item)

                                <li class="flex items-center gap-4 p-5">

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

                    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Order status</h2>

                        @php
                            $steps = [
                                \App\Models\Order::STATUS_PENDING => 'Order placed',
                                \App\Models\Order::STATUS_PROCESSING => 'Processing',
                                \App\Models\Order::STATUS_SHIPPED => 'Shipped',
                                \App\Models\Order::STATUS_COMPLETED => 'Delivered',
                            ];
                            $currentIndex = array_search($order->status, array_keys($steps), true);
                            $currentIndex = $currentIndex === false ? -1 : $currentIndex;
                        @endphp

                        @if ($order->status === \App\Models\Order::STATUS_CANCELLED)
                            <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm font-medium text-red-700">
                                This order was cancelled. Contact us if you need help with your order.
                            </div>
                        @else
                            <ol class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                                @foreach ($steps as $status => $label)
                                    @php $index = $loop->index; $done = $index <= $currentIndex; @endphp

                                    <li class="flex items-start gap-2">
                                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                                            {{ $index + 1 }}
                                        </span>
                                        <span class="text-xs font-medium {{ $done ? 'text-gray-800' : 'text-gray-400' }}">{{ $label }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @endif

                    </section>

                </div>

                <aside class="space-y-6">

                    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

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

                        <div class="mt-4 rounded-xl bg-gray-50 p-3 text-xs text-gray-500">
                            Payment method:
                            <span class="font-semibold text-gray-700">
                                {{ $order->payment_method === 'cod' ? 'Cash on delivery' : ucfirst($order->payment_method) }}
                            </span>
                        </div>

                    </section>

                    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Delivery details</h2>

                        <div class="mt-3 space-y-1 text-sm text-gray-600">
                            <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                            <p>{{ $order->phone }}</p>
                            <p>{{ $order->email }}</p>
                            <p class="pt-2">{{ $order->address }}</p>
                            @if ($order->city)
                                <p>{{ $order->city }}</p>
                            @endif
                        </div>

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

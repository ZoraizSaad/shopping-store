@if ($items->isEmpty())

    <x-empty-state icon="cart" class="mx-auto max-w-2xl">
        <h3 class="mt-4 text-lg font-semibold text-gray-700">Your cart is empty</h3>
        <p class="mt-1 text-sm text-gray-500">Looks like you haven't added anything yet.</p>
        <x-primary-button :href="route('shop.index')" class="mt-5">Start shopping</x-primary-button>
    </x-empty-state>

@else

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">

        {{-- Items --}}
        <div class="space-y-4">

            <div id="cart-items-card" class="rounded-2xl border border-gray-100 bg-white shadow-sm transition-opacity duration-200">

                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Items</h2>

                    <form action="{{ route('cart.clear') }}" method="POST" data-cart-form="clear"
                        onsubmit="return confirm('Remove all items from your cart?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-600">
                            Clear cart
                        </button>
                    </form>
                </div>

                <ul class="divide-y divide-gray-100">

                    @foreach ($items as $item)

                        @php $product = $item['product']; @endphp

                        <li class="flex flex-col gap-4 p-5 transition-opacity duration-200 sm:flex-row sm:items-center">

                            <a href="{{ route('shop.show', $product) }}"
                                class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-amber-50">
                                <x-product-image :product="$product" class="h-full w-full object-cover" />
                            </a>

                            <div class="min-w-0 flex-1">
                                @if ($product->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-600">
                                        {{ $product->category->name }}
                                    </p>
                                @endif

                                <a href="{{ route('shop.show', $product) }}"
                                    class="mt-0.5 block text-sm font-semibold text-gray-800 hover:text-amber-700">
                                    {{ $product->name }}
                                </a>

                                <p class="mt-1 text-xs text-gray-500">
                                    Rs. {{ number_format($product->price, 2) }} each
                                </p>

                                @if ($item['size'])
                                    <p class="mt-1 text-xs font-medium text-gray-600">
                                        Size: <span class="font-semibold text-gray-800">{{ $item['size']->name }}</span>
                                    </p>
                                @endif

                                @if ($item['available'] < $item['quantity'])
                                    <p class="mt-1 text-xs font-medium text-red-600">
                                        Only {{ $item['available'] }} available{{ $item['size'] ? ' in this size' : '' }} — please update quantity.
                                    </p>
                                @endif
                            </div>

                            <form action="{{ route('cart.update', $product) }}" method="POST" data-cart-form="update"
                                class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="line_key" value="{{ $item['key'] }}">

                                <label for="quantity-{{ str_replace(':', '-', $item['key']) }}" class="sr-only">Quantity</label>

                                <div class="inline-flex items-center gap-2">
                                    <button type="button" data-qty-change="-1"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-700 ring-1 ring-gray-200 transition duration-150 hover:bg-gray-200 hover:text-gray-900 active:scale-95 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-gray-100 disabled:hover:text-gray-700"
                                        aria-label="Decrease quantity" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                        </svg>
                                    </button>

                                    <input id="quantity-{{ str_replace(':', '-', $item['key']) }}" type="number" name="quantity"
                                        min="1" max="{{ $item['available'] }}" value="{{ $item['quantity'] }}" readonly
                                        data-qty-input
                                        class="h-8 w-10 border-0 bg-transparent p-0 text-center text-sm font-bold text-gray-900 focus:outline-none focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">

                                    <button type="button" data-qty-change="1"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-700 ring-1 ring-gray-200 transition duration-150 hover:bg-gray-200 hover:text-gray-900 active:scale-95 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-gray-100 disabled:hover:text-gray-700"
                                        aria-label="Increase quantity" {{ $item['quantity'] >= $item['available'] ? 'disabled' : '' }}>
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>

                            </form>

                            <div class="flex items-center justify-between gap-4 sm:w-32 sm:flex-col sm:items-end">

                                <p class="text-sm font-bold text-gray-900">
                                    Rs. {{ number_format($item['line_total'], 2) }}
                                </p>

                                <form action="{{ route('cart.remove', $product) }}" method="POST" data-cart-form="remove">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="line_key" value="{{ $item['key'] }}">

                                    <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-600">
                                        Remove
                                    </button>
                                </form>

                            </div>

                        </li>

                    @endforeach

                </ul>

            </div>

            <a href="{{ route('shop.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
                </svg>
                Continue shopping
            </a>

        </div>

        {{-- Summary --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">

            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Order summary</h2>

                @if ($freeShippingRemaining > 0)
                    <div class="mt-4 rounded-xl bg-amber-50 p-3">
                        <p class="text-xs font-medium text-amber-800">
                            Add Rs. {{ number_format($freeShippingRemaining, 2) }} more for free delivery.
                        </p>

                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-amber-200">
                            <div class="h-full rounded-full bg-amber-500"
                                style="width: {{ min(100, ($subtotal / max(1, $freeShippingThreshold)) * 100) }}%"></div>
                        </div>
                    </div>
                @else
                    <div class="mt-4 rounded-xl bg-green-50 p-3 text-xs font-medium text-green-700">
                        You have unlocked free delivery.
                    </div>
                @endif

                <dl class="mt-5 space-y-3 text-sm">

                    <div class="flex items-center justify-between">
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd class="font-semibold text-gray-800">Rs. {{ number_format($subtotal, 2) }}</dd>
                    </div>

                    <div class="flex items-center justify-between">
                        <dt class="text-gray-500">
                            Delivery
                            <span class="text-[10px] font-semibold uppercase tracking-wide text-gray-400">est.</span>
                        </dt>
                        <dd class="font-semibold text-gray-800">
                            {{ $shipping > 0 ? 'Rs. '.number_format($shipping, 2) : 'Free' }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                        <dt class="text-base font-bold text-gray-900">Estimated total</dt>
                        <dd class="text-base font-bold text-gray-900">Rs. {{ number_format($total, 2) }}</dd>
                    </div>

                </dl>

                <p class="mt-3 text-xs text-gray-400">
                    The final delivery fee is based on your city at checkout.
                </p>

                @auth
                    <x-primary-button :href="route('checkout.index')" class="mt-6 w-full">
                        Proceed to checkout
                    </x-primary-button>
                @else
                    <x-primary-button :href="route('login')" class="mt-6 w-full">
                        Log in to checkout
                    </x-primary-button>

                    <p class="mt-3 text-center text-xs text-gray-500">
                        New here?
                        <a href="{{ route('register') }}" class="font-semibold text-amber-700 hover:text-amber-800">
                            Create an account
                        </a>
                    </p>
                @endauth

            </div>

        </aside>

    </div>

@endif

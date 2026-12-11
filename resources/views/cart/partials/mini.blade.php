@if ($items->isEmpty())

    <div class="px-3 py-6 text-center">
        <p class="text-sm font-medium text-gray-700">Your cart is empty</p>
        <a href="{{ route('shop.index') }}" class="mt-2 inline-block text-xs font-semibold text-amber-700 hover:text-amber-800">
            Start shopping
        </a>
    </div>

@else

    <div class="flex items-center justify-between px-1 pb-2">
        <p class="text-sm font-semibold text-gray-900">Your cart</p>
        <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-amber-700 hover:text-amber-800">
            View cart
        </a>
    </div>

    <ul class="max-h-64 space-y-3 overflow-y-auto pr-1">

        @foreach ($items->take(4) as $item)
            <li class="flex items-center gap-3">
                <a href="{{ route('shop.show', $item['product']) }}"
                    class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-amber-50">
                    <x-product-image :product="$item['product']" class="h-full w-full object-cover" />
                </a>

                <div class="min-w-0 flex-1">
                    <a href="{{ route('shop.show', $item['product']) }}"
                        class="block truncate text-xs font-semibold text-gray-800 hover:text-amber-700">
                        {{ $item['product']->name }}
                    </a>
                    <p class="mt-0.5 text-[11px] text-gray-500">
                        @if ($item['size'])
                            Size {{ $item['size']->name }} ·
                        @endif
                        Qty {{ $item['quantity'] }}
                    </p>
                </div>

                <p class="shrink-0 text-xs font-bold text-gray-900">
                    Rs. {{ number_format($item['line_total'], 2) }}
                </p>
            </li>
        @endforeach

    </ul>

    @if ($items->count() > 4)
        <p class="mt-2 px-1 text-[11px] text-gray-400">
            + {{ $items->count() - 4 }} more {{ \Illuminate\Support\Str::plural('item', $items->count() - 4) }}
        </p>
    @endif

    <div class="mt-3 flex items-center justify-between border-t border-gray-100 px-1 pt-3 text-sm">
        <span class="text-gray-500">Subtotal</span>
        <span class="font-bold text-gray-900">Rs. {{ number_format($subtotal, 2) }}</span>
    </div>

    <div class="mt-4 grid grid-cols-2 gap-2">
        <a href="{{ route('cart.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700">
            View cart
        </a>

        <a href="{{ route('checkout.index') }}"
            class="inline-flex items-center justify-center rounded-lg bg-amber-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
            Checkout
        </a>
    </div>

@endif

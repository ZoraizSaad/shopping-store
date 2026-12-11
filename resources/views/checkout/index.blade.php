<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <div class="border-b border-gray-100 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-amber-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('cart.index') }}" class="hover:text-amber-600">Cart</a>
                    <span>/</span>
                    <span class="text-gray-600">Checkout</span>
                </nav>

                <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Checkout</h1>
                <p class="mt-2 text-sm text-gray-500">Complete your details and place your order.</p>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <x-flash-message />

            @if ($errors->has('cart'))
                <x-alert type="error" class="mb-6">{{ $errors->first('cart') }}</x-alert>
            @endif

            <form data-ajax data-loading-text="Placing order…" action="{{ route('checkout.store') }}" method="POST" data-prevent-double-submit
                x-data="{
                    city: @js(old('city', '')),
                    costs: @js($cityCosts),
                    subtotal: {{ (float) $subtotal }},
                    freeThreshold: {{ (float) $freeShippingThreshold }},
                    fallback: {{ \App\Services\CartService::SHIPPING_FLAT }},
                    get delivery() {
                        if (this.subtotal >= this.freeThreshold) return 0;
                        if (! this.city) return null;
                        return Number(this.costs[this.city] ?? this.fallback);
                    },
                    get deliveryLabel() {
                        if (this.subtotal >= this.freeThreshold) return 'Free';
                        if (this.delivery === null) return 'Select your city';
                        return this.delivery > 0 ? this.money(this.delivery) : 'Free';
                    },
                    get total() {
                        return Number(this.subtotal) + Number(this.delivery ?? 0);
                    },
                    get totalLabel() {
                        return this.money(this.total);
                    },
                    money(value) {
                        return 'Rs. ' + Number(value).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });
                    },
                }">

                @csrf

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]">

                    <div class="space-y-6">

                        {{-- Contact --}}
                        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Contact details</h2>

                            <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">

                                <div>
                                    <x-input-label for="customer_name" value="Full name *" />
                                    <x-text-input id="customer_name" name="customer_name" type="text" class="mt-2 block w-full"
                                        :value="old('customer_name', Auth::user()->name)" required autocomplete="name" />
                                    <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="phone" value="Phone number *" />
                                    <x-text-input id="phone" name="phone" type="text" class="mt-2 block w-full"
                                        :value="old('phone', Auth::user()->phone)" placeholder="+977 98XXXXXXXX" required autocomplete="tel" />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>

                                <div class="sm:col-span-2">
                                    <x-input-label for="email" value="Email address *" />
                                    <x-text-input id="email" name="email" type="email" class="mt-2 block w-full"
                                        :value="old('email', Auth::user()->email)" required autocomplete="email" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                            </div>

                        </section>

                        {{-- Shipping --}}
                        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Delivery address</h2>

                            <div class="mt-4 space-y-5">

                                <div>
                                    <x-input-label for="address" value="Street address *" />
                                    <x-textarea id="address" name="address" rows="3" class="mt-2"
                                        placeholder="House number, street, area" required>{{ old('address', Auth::user()->address) }}</x-textarea>
                                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="city" :value="$cities->isNotEmpty() ? 'City *' : 'City'" />

                                    @if ($cities->isNotEmpty())
                                        <select id="city" name="city" x-model="city" required autocomplete="address-level2"
                                            class="mt-2 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                            <option value="">Select your city</option>

                                            @foreach ($cities as $city)
                                                <option value="{{ $city->name }}" @selected(old('city') === $city->name)>
                                                    {{ $city->name }}  {{ (float) $city->delivery_cost > 0 ? 'Rs. '.number_format((float) $city->delivery_cost, 2) : 'Free delivery' }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                                            <span>Delivery fee is based on your city.</span>
                                            <span class="font-semibold text-amber-700" x-text="deliveryLabel">
                                                {{ $shipping === null ? 'Select your city' : ($shipping > 0 ? 'Rs. '.number_format($shipping, 2) : 'Free') }}
                                            </span>
                                        </div>
                                    @else
                                        <x-text-input id="city" name="city" type="text" class="mt-2 block w-full"
                                            x-model="city" :value="old('city')" placeholder="Kathmandu"
                                            autocomplete="address-level2" />
                                        <p class="mt-2 text-xs text-gray-500">Delivery charges are confirmed when your order is reviewed.</p>
                                    @endif

                                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="notes" value="Order notes (optional)" />
                                    <x-textarea id="notes" name="notes" rows="2" class="mt-2"
                                        placeholder="Delivery instructions or anything we should know">{{ old('notes') }}</x-textarea>
                                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                                </div>

                            </div>

                        </section>

                        {{-- Payment --}}
                        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Payment method</h2>

                            <div class="mt-4 space-y-3">

                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4 ring-1 ring-inset ring-amber-200">
                                    <input type="radio" name="payment_method" value="cod" checked
                                        class="mt-0.5 border-gray-300 text-amber-600 focus:ring-amber-500">

                                    <span>
                                        <span class="block text-sm font-semibold text-gray-800">Cash on delivery</span>
                                        <span class="mt-0.5 block text-xs text-gray-500">Pay in cash when your order arrives.</span>
                                    </span>
                                </label>

                                <label class="flex cursor-not-allowed items-start gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 opacity-70">
                                    <input type="radio" name="payment_method" value="card" disabled
                                        class="mt-0.5 border-gray-300 text-amber-600 focus:ring-amber-500">

                                    <span>
                                        <span class="block text-sm font-semibold text-gray-600">Card payment</span>
                                        <span class="mt-0.5 block text-xs text-gray-400">Coming soon.</span>
                                    </span>
                                </label>

                            </div>

                            <x-input-error :messages="$errors->get('payment_method')" class="mt-3" />

                        </section>

                    </div>

                    {{-- Summary --}}
                    <aside class="lg:sticky lg:top-24 lg:self-start">

                        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Your order</h2>

                            <ul class="mt-4 divide-y divide-gray-100">

                                @foreach ($items as $item)
                                    <li class="flex items-center gap-3 py-3">

                                        <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-amber-50">
                                            <x-product-image :product="$item['product']" class="h-full w-full object-cover" />
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-gray-800">{{ $item['product']->name }}</p>
                                            <p class="text-xs text-gray-500">
                                                @if ($item['size'])
                                                    Size {{ $item['size']->name }} Â·
                                                @endif
                                                Qty {{ $item['quantity'] }}
                                            </p>
                                        </div>

                                        <p class="text-sm font-semibold text-gray-800">
                                            Rs. {{ number_format($item['line_total'], 2) }}
                                        </p>

                                    </li>
                                @endforeach

                            </ul>

                            <dl class="mt-5 space-y-3 border-t border-gray-100 pt-4 text-sm">

                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-500">Subtotal</dt>
                                    <dd class="font-semibold text-gray-800">Rs. {{ number_format($subtotal, 2) }}</dd>
                                </div>

                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-500">Delivery</dt>
                                    <dd class="font-semibold text-gray-800" x-text="deliveryLabel">
                                        {{ $shipping === null ? 'Select your city' : ($shipping > 0 ? 'Rs. '.number_format($shipping, 2) : 'Free') }}
                                    </dd>
                                </div>

                                <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                                    <dt class="text-base font-bold text-gray-900">Total</dt>
                                    <dd class="text-base font-bold text-gray-900" x-text="totalLabel">Rs. {{ number_format($total, 2) }}</dd>
                                </div>

                            </dl>

                            <x-primary-button class="mt-6 w-full">
                                Place order
                            </x-primary-button>

                            <p class="mt-3 text-center text-xs text-gray-400">
                                By placing your order you agree to our store policies.
                            </p>

                        </div>

                    </aside>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>



<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-3xl font-bold text-gray-800">Delivery fees</h1>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                            {{ $activeCount }} active
                        </span>
                    </div>
                    <p class="mt-2 text-gray-500">Set the delivery charge customers pay for each city at checkout.</p>
                </div>

                <x-primary-button :href="route('admin.delivery-cities.create')">+ Add city</x-primary-button>
            </div>

            <x-flash-message />

            <div class="mb-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <form action="{{ route('admin.delivery-settings.update') }}" method="POST"
                    data-ajax-save data-ajax-save-delivery-settings
                    class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                    @csrf
                    @method('PATCH')

                    <div class="max-w-md flex-1">
                        <label for="free_delivery_threshold" class="block text-sm font-semibold text-gray-700">
                            Free delivery amount (Rs.)
                        </label>
                        <p class="mt-1 text-xs text-gray-500">
                            Delivery becomes free when the cart subtotal reaches this amount.
                        </p>

                        <input id="free_delivery_threshold" name="free_delivery_threshold" type="number"
                            step="0.01" min="0" required
                            value="{{ old('free_delivery_threshold', $freeDeliveryThreshold) }}"
                            class="mt-3 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">

                        <p class="mt-2 hidden text-xs text-red-600" data-error-for="free_delivery_threshold"></p>
                        <x-input-error :messages="$errors->get('free_delivery_threshold')" class="mt-2" />
                    </div>

                    <x-primary-button class="shrink-0">Save amount</x-primary-button>

                </form>
            </div>

            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>

                <p>
                    The matching city fee is added automatically when a customer selects their city during checkout.
                    Orders of Rs. <span data-free-delivery-threshold>{{ number_format($freeDeliveryThreshold) }}</span> or more receive free delivery.
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-lg font-semibold text-gray-800">Delivery cities</h2>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-sm text-gray-600">
                            <tr>
                                <th class="px-6 py-4 font-semibold">City</th>
                                <th class="px-6 py-4 font-semibold">Delivery fee</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100" data-ajax-table-body>

                            @forelse ($cities as $city)

                                <tr class="bg-white transition hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </div>

                                            <p class="font-semibold text-gray-800">{{ $city->name }}</p>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm font-semibold text-gray-800">
                                            {{ (float) $city->delivery_cost > 0 ? 'Rs. '.number_format((float) $city->delivery_cost, 2) : 'Free' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($city->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-500">
                                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                                Hidden
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">

                                            <x-secondary-button :href="route('admin.delivery-cities.edit', $city)" class="!px-3 !py-1.5 !text-[11px]">
                                                Edit
                                            </x-secondary-button>

                                            <form action="{{ route('admin.delivery-cities.destroy', $city) }}" method="POST"
                                                data-ajax-delete
                                                data-confirm="Delete the delivery fee for {{ e($city->name) }}?"
                                                data-confirm-title="Delete delivery city">
                                                @csrf
                                                @method('DELETE')

                                                <x-danger-button class="!px-3 !py-1.5 !text-[11px]">
                                                    Delete
                                                </x-danger-button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-400">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0-7h4l4 4v3h-8V9z" />
                                            </svg>
                                        </div>

                                        <h3 class="mt-3 text-lg font-semibold text-gray-700">No delivery cities yet</h3>
                                        <p class="mt-1 text-sm text-gray-500">Add a city and its delivery fee to start accepting orders there.</p>

                                        <x-primary-button :href="route('admin.delivery-cities.create')" class="mt-5">
                                            Add your first city
                                        </x-primary-button>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>

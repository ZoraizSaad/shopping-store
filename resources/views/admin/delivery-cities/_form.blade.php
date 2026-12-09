@php
    $city = $city ?? null;
@endphp

<div class="space-y-6">

    <div>
        <x-input-label for="name" value="City name *" />
        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full"
            :value="old('name', $city?->name)" placeholder="e.g. Kathmandu" required autofocus />
        <p class="mt-2 text-xs text-gray-500">This is the city customers select in the checkout form.</p>
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="delivery_cost" value="Delivery fee (Rs.) *" />
        <x-text-input id="delivery_cost" name="delivery_cost" type="number" step="0.01" min="0" class="mt-2 block w-full"
            :value="old('delivery_cost', $city?->delivery_cost)" placeholder="0.00" required />
        <p class="mt-2 text-xs text-gray-500">Set 0 for free delivery in this city.</p>
        <x-input-error :messages="$errors->get('delivery_cost')" class="mt-2" />
    </div>

    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

        <input type="hidden" name="is_active" value="0">

        <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
            <input type="checkbox" name="is_active" value="1"
                @checked((bool) old('is_active', $city?->is_active ?? true))
                class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
            Offer delivery to this city at checkout
        </label>

        <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
    </div>

</div>

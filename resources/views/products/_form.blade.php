@php
    $product = $product ?? null;

    $sizeRows = old('sizes', $product?->sizes?->map(fn ($size) => [
        'name' => $size->name,
        'stock' => $size->stock,
    ])->values()->all() ?? []);
@endphp

<div class="space-y-6">

    {{-- Product Name --}}
    <div>
        <x-input-label for="name" :value="__('Product Name')" />

        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full"
            :value="old('name', $product?->name)" placeholder="Enter product name" autofocus autocomplete="name" />

        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    {{-- Category --}}
    <div>
        <x-input-label for="category_id" :value="__('Category')" />

        <select id="category_id" name="category_id"
            class="mt-2 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            <option value="">Uncategorised</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>

                @foreach ($category->children as $child)
                    <option value="{{ $child->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $child->id)>
                        &nbsp;&nbsp;↳ {{ $child->name }}
                    </option>
                @endforeach
            @endforeach
        </select>

        <p class="mt-2 text-xs text-gray-500">
            Choose a category or subcategory. Manage them from
            <a href="{{ route('admin.categories.index') }}" class="font-semibold text-amber-700 hover:text-amber-800">Categories</a>.
        </p>

        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    {{-- Description --}}
    <div>
        <x-input-label for="description" :value="__('Description')" />

        <x-textarea id="description" name="description" rows="4" class="mt-2"
            placeholder="Describe the product, materials, sizing or anything helpful">{{ old('description', $product?->description) }}</x-textarea>

        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        {{-- Price --}}
        <div>
            <x-input-label for="price" :value="__('Price (Rs.)')" />

            <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-2 block w-full"
                :value="old('price', $product?->price)" placeholder="0.00" />

            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>

        {{-- Stock --}}
        <div>
            <x-input-label for="stock" :value="__('Stock quantity')" />

            <x-text-input id="stock" name="stock" type="number" min="0" max="1000000" class="mt-2 block w-full"
                :value="old('stock', $product?->stock ?? 0)" placeholder="0" />

            <p class="mt-2 text-xs text-gray-500">Used for products without sizes. Set to 0 to show as out of stock.</p>

            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
        </div>

    </div>

    {{-- Sizes --}}
    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4" x-data="{ sizes: @js($sizeRows) }">

        <input type="hidden" name="sizes_present" value="1">

        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-gray-800">Sizes &amp; per-size stock</h3>
                <p class="mt-1 text-xs text-gray-500">
                    Add sizes for clothing, shoes, and similar products. Total stock is calculated from the sizes.
                </p>
            </div>

            <button type="button" @click="sizes.push({ name: '', stock: 0 })"
                class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs font-semibold text-amber-700 shadow-sm transition hover:bg-amber-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add size
            </button>
        </div>

        <p x-show="sizes.length === 0" class="mt-4 rounded-lg border border-dashed border-gray-300 bg-white px-3 py-4 text-center text-xs text-gray-400">
            No sizes yet. This product uses the stock quantity above.
        </p>

        <div class="mt-4 space-y-2">
            <template x-for="(size, index) in sizes" :key="index">
                <div class="flex items-center gap-2">
                    <div class="w-0 flex-1">
                        <input type="text" x-model="size.name" :name="`sizes[${index}][name]`"
                            placeholder="Size (e.g. S, M, 42)"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    </div>

                    <div class="w-28">
                        <input type="number" min="0" max="1000000" x-model.number="size.stock"
                            :name="`sizes[${index}][stock]`" placeholder="Stock"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    </div>

                    <button type="button" @click="sizes.splice(index, 1)"
                        class="rounded-lg border border-gray-200 bg-white p-2 text-gray-400 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        aria-label="Remove size">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </template>
        </div>

        <x-input-error :messages="$errors->get('sizes')" class="mt-3" />
        <x-input-error :messages="$errors->get('sizes.*.name')" class="mt-3" />
        <x-input-error :messages="$errors->get('sizes.*.stock')" class="mt-3" />

    </div>

    {{-- Product Image --}}
    <div>
        <x-input-label for="image" :value="__('Product Image')" />

        @if ($product?->imageUrl())
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                    class="h-24 w-24 rounded-xl object-cover"
                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder-product.svg') }}';">
                <p class="text-xs text-gray-500">Upload a new image to replace this one.</p>
            </div>
        @endif

        <img id="product-image-preview" src="" alt="Selected product image preview" class="mt-3 hidden h-24 w-24 rounded-xl object-cover">

        <x-file-input id="image" name="image" accept="image/*" class="mt-2 block w-full" data-image-preview="#product-image-preview" />

        <p class="mt-2 text-xs text-gray-500">JPG, PNG or WebP. Max 2MB.</p>

        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    {{-- Visibility --}}
    <div class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 sm:grid-cols-2">

        <div>
            <input type="hidden" name="is_featured" value="0">

            <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
                <input type="checkbox" name="is_featured" value="1"
                    @checked((bool) old('is_featured', $product?->is_featured ?? false))
                    class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                Feature on the home page
            </label>
        </div>

        <div>
            <input type="hidden" name="is_active" value="0">

            <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
                <input type="checkbox" name="is_active" value="1"
                    @checked((bool) old('is_active', $product?->is_active ?? true))
                    class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                Show in the shop
            </label>
        </div>

    </div>

</div>

@php
    $category = $category ?? null;
    $hasChildren = $category?->children()->exists() ?? false;
@endphp

<div class="space-y-6">

    <div>
        <x-input-label for="name" value="Category name *" />
        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full"
            :value="old('name', $category?->name)" placeholder="e.g. Electronics or Smartphones" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="parent_id" value="Parent category" />
        <select id="parent_id" name="parent_id" @disabled($hasChildren)
            class="mt-2 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 disabled:cursor-not-allowed disabled:bg-gray-50">
            <option value="">None — top-level category</option>

            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected((string) old('parent_id', request('parent', $category?->parent_id)) === (string) $parent->id)>
                    {{ $parent->name }}
                </option>
            @endforeach
        </select>

        @if ($hasChildren)
            <p class="mt-2 text-xs text-amber-600">
                This category has subcategories, so it stays top-level.
            </p>
        @else
            <p class="mt-2 text-xs text-gray-500">
                Leave empty for a top-level category.
            </p>
        @endif

        <x-input-error :messages="$errors->get('parent_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <x-textarea id="description" name="description" rows="3" class="mt-2"
            placeholder="Short description shown on the shop page">{{ old('description', $category?->description) }}</x-textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="image" value="Category image" />

        @if ($category?->imageUrl())
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}"
                    class="h-20 w-32 rounded-xl object-cover"
                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder-product.svg') }}';">
                <p class="text-xs text-gray-500">Upload a new image to replace this one.</p>
            </div>
        @endif

        <x-file-input id="image" name="image" accept="image/*" class="mt-2 block w-full" />
        <p class="mt-2 text-xs text-gray-500">JPG, PNG or WebP. Max 2MB.</p>
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

        <input type="hidden" name="is_active" value="0">

        <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
            <input type="checkbox" name="is_active" value="1"
                @checked((bool) old('is_active', $category?->is_active ?? true))
                class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
            Show this category on the storefront
        </label>

        <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
    </div>

</div>

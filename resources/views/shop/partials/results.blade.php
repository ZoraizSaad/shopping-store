<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

    <p class="text-sm text-gray-500" aria-live="polite">
        Showing <span class="font-semibold text-gray-700">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span>
        of <span class="font-semibold text-gray-700">{{ $products->total() }}</span>
    </p>

    <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2" data-shop-sort-form>

        @if ($selectedCategory)
            <input type="hidden" name="category" value="{{ $selectedCategory->slug }}">
        @endif

        @if (request('q'))
            <input type="hidden" name="q" value="{{ request('q') }}">
        @endif

        @if (request()->boolean('featured'))
            <input type="hidden" name="featured" value="1">
        @endif

        <label for="sort" class="text-xs font-medium text-gray-500">Sort by</label>

        <select id="sort" name="sort"
            class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400">
            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest</option>
            <option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option>
            <option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
            <option value="name" @selected(request('sort') === 'name')>Name A–Z</option>
        </select>

    </form>

</div>

@if ($products->isNotEmpty())

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>

@else

    <x-empty-state>
        <h3 class="mt-4 text-lg font-semibold text-gray-700">No products found</h3>
        <p class="mt-1 text-sm text-gray-500">
            Try another search or browse a different category.
        </p>
        <x-primary-button :href="route('shop.index')" class="mt-5">View all products</x-primary-button>
    </x-empty-state>

@endif

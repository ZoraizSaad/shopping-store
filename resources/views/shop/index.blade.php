<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        {{-- Page header --}}
        <div class="border-b border-gray-100 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

                <nav class="flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-amber-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('shop.index') }}" class="hover:text-amber-600">Shop</a>
                    @if ($selectedCategory)
                        <span>/</span>
                        <span class="text-gray-600">{{ $selectedCategory->name }}</span>
                    @endif
                </nav>

                <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                            {{ $selectedCategory->name ?? 'Shop all products' }}
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm text-gray-500">
                            {{ $selectedCategory->description ?? 'Browse our full collection of quality products at prices you will love.' }}
                        </p>
                    </div>

                    <p class="shrink-0 rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                        {{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
                    </p>

                </div>

            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">

                {{-- Filters --}}
                <aside class="space-y-5">

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Search</h2>

                        <form action="{{ route('shop.index') }}" method="GET" class="mt-3 space-y-3">

                            @if ($selectedCategory)
                                <input type="hidden" name="category" value="{{ $selectedCategory->slug }}">
                            @endif

                            @if (request()->boolean('featured'))
                                <input type="hidden" name="featured" value="1">
                            @endif

                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                                </svg>

                                <input type="search" name="q" value="{{ request('q') }}"
                                    placeholder="Search products…"
                                    class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2 pl-9 pr-3 text-sm focus:border-amber-400 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-400">
                            </div>

                            <x-primary-button class="w-full">Apply search</x-primary-button>

                        </form>

                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Categories</h2>

                            @if ($selectedCategory)
                                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">
                                    Clear
                                </a>
                            @endif
                        </div>

                        <ul class="mt-4 space-y-1">

                            <li>
                                <a href="{{ route('shop.index', array_filter(['q' => request('q'), 'featured' => request('featured')])) }}"
                                    class="flex items-center justify-between rounded-lg px-3 py-2 text-sm {{ ! $selectedCategory ? 'bg-amber-50 font-semibold text-amber-700' : 'text-gray-600 hover:bg-gray-50' }}">
                                    All products
                                </a>
                            </li>

                            @foreach ($categories as $category)
                                @php
                                    $categoryTotal = $category->products_count + $category->children->sum('products_count');
                                @endphp

                                <li>
                                    <a href="{{ route('shop.index', array_filter(['category' => $category->slug, 'q' => request('q'), 'featured' => request('featured')])) }}"
                                        class="flex items-center justify-between rounded-lg px-3 py-2 text-sm {{ $selectedCategory?->id === $category->id ? 'bg-amber-50 font-semibold text-amber-700' : 'text-gray-700 hover:bg-gray-50' }}">

                                        <span>{{ $category->name }}</span>

                                        <span class="text-xs text-gray-400">{{ $categoryTotal }}</span>

                                    </a>

                                    @if ($category->children->isNotEmpty())
                                        <ul class="ml-3 border-l border-gray-100 pl-2">
                                            @foreach ($category->children as $child)
                                                <li>
                                                    <a href="{{ route('shop.index', array_filter(['category' => $child->slug, 'q' => request('q'), 'featured' => request('featured')])) }}"
                                                        class="flex items-center justify-between rounded-lg px-3 py-1.5 text-xs {{ $selectedCategory?->id === $child->id ? 'font-semibold text-amber-700' : 'text-gray-500 hover:text-amber-700' }}">
                                                        <span>{{ $child->name }}</span>
                                                        <span class="text-gray-400">{{ $child->products_count }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach

                        </ul>

                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Highlights</h2>

                        <div class="mt-3 space-y-2">

                            <a href="{{ route('shop.index', array_filter(['featured' => 1, 'category' => $selectedCategory?->slug, 'q' => request('q')])) }}"
                                class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm {{ request()->boolean('featured') ? 'bg-amber-50 font-semibold text-amber-700' : 'text-gray-600 hover:bg-gray-50' }}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.5 3.5l2.3 4.7 5.2.8-3.8 3.7.9 5.2-4.6-2.5-4.6 2.5.9-5.2L4 8.9l5.2-.8 2.3-4.6z" />
                                </svg>
                                Featured only
                            </a>

                            <a href="{{ route('shop.index', array_filter(['sort' => 'latest', 'category' => $selectedCategory?->slug, 'q' => request('q')])) }}"
                                class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Newest first
                            </a>

                        </div>

                    </div>

                </aside>

                {{-- Products --}}
                <div>

                    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <p class="text-sm text-gray-500">
                            Showing <span class="font-semibold text-gray-700">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span>
                            of <span class="font-semibold text-gray-700">{{ $products->total() }}</span>
                        </p>

                        <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2">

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

                            <select id="sort" name="sort" onchange="this.form.submit()"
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

                </div>

            </div>

        </div>

    </div>

</x-app-layout>

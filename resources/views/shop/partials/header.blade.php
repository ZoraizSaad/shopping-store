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

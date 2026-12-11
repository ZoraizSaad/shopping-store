<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8 flex flex-col items-center justify-between gap-4 sm:flex-row">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        {{ Auth::user()->isAdmin() ? 'Products' : 'Shop Products' }}
                    </h1>

                    <p class="mt-2 text-gray-500">
                        {{ Auth::user()->isAdmin() ? 'Manage all your products here.' : 'Browse our latest products and find something you love.' }}
                    </p>
                </div>

                @if (Auth::user()->isAdmin())
                    <div class="flex flex-wrap gap-3">
                        <x-secondary-button :href="route('admin.categories.index')">Categories</x-secondary-button>
                        <x-primary-button :href="route('products.create')">+ Add Product</x-primary-button>
                    </div>
                @endif

            </div>

            <x-flash-message />

            @if (Auth::user()->isAdmin())

                <!-- Products Table -->
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
                        <h2 class="text-lg font-semibold text-gray-800">All Products</h2>
                        <span class="text-sm text-gray-500">{{ $products->total() }} total</span>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full text-left">

                            <thead class="bg-gray-50 text-sm text-gray-600">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Image</th>
                                    <th class="px-6 py-4 font-semibold">Name</th>
                                    <th class="px-6 py-4 font-semibold">Category</th>
                                    <th class="px-6 py-4 font-semibold">Price</th>
                                    <th class="px-6 py-4 font-semibold">Stock</th>
                                    <th class="px-6 py-4 font-semibold">Featured</th>
                                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100" data-ajax-table-body>

                                @forelse ($products as $product)

                                    <tr class="transition hover:bg-gray-50">

                                        <td class="px-6 py-4">
                                            <div class="h-14 w-14 overflow-hidden rounded-xl bg-amber-50">
                                                <x-product-image :product="$product" class="h-full w-full object-cover" />
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <a href="{{ route('shop.show', $product) }}" class="font-semibold text-gray-800 hover:text-amber-700">
                                                {{ $product->name }}
                                            </a>
                                            <p class="mt-0.5 max-w-xs truncate text-xs text-gray-400">
                                                {{ $product->description ?? 'No description' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($product->category)
                                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                    {{ $product->category->name }}
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-400">Uncategorised</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-800">
                                                Rs. {{ number_format($product->price, 2) }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if (! $product->is_active)
                                                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-500">Hidden</span>
                                            @elseif ($product->stock <= 0)
                                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Out of stock</span>
                                            @elseif ($product->isLowStock())
                                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ $product->stock }} left</span>
                                            @else
                                                <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">{{ $product->stock }}</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($product->is_featured)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-500 px-2.5 py-1 text-xs font-semibold text-white">
                                                    Featured
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-400">—</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-end gap-3">

                                                <x-secondary-button :href="route('products.edit', $product)" class="!px-3 !py-1.5 !text-[11px]">
                                                    Edit
                                                </x-secondary-button>

                                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                    data-ajax-delete
                                                    data-confirm="Delete {{ e($product->name) }}? This cannot be undone."
                                                    data-confirm-title="Delete product">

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
                                        <td colspan="7" class="px-6 py-16 text-center">
                                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-400">
                                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                                </svg>
                                            </div>

                                            <h3 class="text-lg font-semibold text-gray-700">No Products Found</h3>
                                            <p class="mt-2 text-sm text-gray-500">You haven't added any products yet.</p>

                                            <x-primary-button :href="route('products.create')" class="mt-4">
                                                Add Your First Product
                                            </x-primary-button>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if ($products->hasPages())
                        <div class="border-t border-gray-100 px-6 py-4">
                            {{ $products->links() }}
                        </div>
                    @endif

                </div>

            @else

                <!-- Shopping Grid -->
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        {{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
                    </p>

                    <x-primary-button :href="route('shop.index')">Open full shop</x-primary-button>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                    @forelse ($products as $product)

                        <x-product-card :product="$product" :show-add-to-cart="false" />

                    @empty

                        <x-empty-state class="col-span-full">
                            <h3 class="mt-3 text-lg font-semibold text-gray-700">No products available</h3>
                            <p class="mt-2 text-sm text-gray-500">Check back soon for new arrivals.</p>
                        </x-empty-state>

                    @endforelse

                </div>

                @if ($products->hasPages())
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif

            @endif

        </div>

    </div>

</x-app-layout>

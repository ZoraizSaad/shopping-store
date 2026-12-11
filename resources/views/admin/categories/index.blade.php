<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Categories</h1>
                    <p class="mt-2 text-gray-500">Create categories and subcategories to organise your store.</p>
                </div>

                <x-primary-button :href="route('admin.categories.create')">+ Add Category</x-primary-button>
            </div>

            <x-flash-message />

            <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Top-level categories</p>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $topLevelCount }}</p>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Subcategories</p>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $subcategoryCount }}</p>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total categories</p>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $topLevelCount + $subcategoryCount }}</p>
                </div>

            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-lg font-semibold text-gray-800">Category tree</h2>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-sm text-gray-600">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Category</th>
                                <th class="px-6 py-4 font-semibold">Type</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100" data-ajax-table-body>

                            @forelse ($categories as $category)

                                <tr class="bg-white transition hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-amber-50">
                                                @if ($category->imageUrl())
                                                    <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}"
                                                        class="h-full w-full object-cover" loading="lazy"
                                                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder-product.svg') }}';">
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-amber-400">
                                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h7" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <div>
                                                <p class="font-semibold text-gray-800">{{ $category->name }}</p>
                                                <p class="text-xs text-gray-400">{{ $category->slug }}</p>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                            Top-level
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($category->is_active)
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

                                            <a href="{{ route('admin.categories.create', ['parent' => $category->id]) }}"
                                                class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50">
                                                + Subcategory
                                            </a>

                                            <x-secondary-button :href="route('admin.categories.edit', $category)" class="!px-3 !py-1.5 !text-[11px]">
                                                Edit
                                            </x-secondary-button>

                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                                data-ajax-delete
                                                data-confirm="Delete {{ e($category->name) }}? Its subcategories will become top-level categories."
                                                data-confirm-title="Delete category">
                                                @csrf
                                                @method('DELETE')

                                                <x-danger-button class="!px-3 !py-1.5 !text-[11px]">
                                                    Delete
                                                </x-danger-button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                                @foreach ($category->children as $child)

                                    <tr class="bg-gray-50/60 transition hover:bg-gray-50">

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3 pl-8">

                                                <span class="text-gray-300">↳</span>

                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-500">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5a2 2 0 012 2v5a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <p class="text-sm font-semibold text-gray-700">{{ $child->name }}</p>
                                                    <p class="text-xs text-gray-400">{{ $child->slug }}</p>
                                                </div>

                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                Subcategory
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($child->is_active)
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

                                                <x-secondary-button :href="route('admin.categories.edit', $child)" class="!px-3 !py-1.5 !text-[11px]">
                                                    Edit
                                                </x-secondary-button>

                                                <form action="{{ route('admin.categories.destroy', $child) }}" method="POST"
                                                    data-ajax-delete
                                                    data-confirm="Delete {{ e($child->name) }}?"
                                                    data-confirm-title="Delete subcategory">
                                                    @csrf
                                                    @method('DELETE')

                                                    <x-danger-button class="!px-3 !py-1.5 !text-[11px]">
                                                        Delete
                                                    </x-danger-button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                            @empty

                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-400">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h7" />
                                            </svg>
                                        </div>

                                        <h3 class="mt-3 text-lg font-semibold text-gray-700">No categories yet</h3>
                                        <p class="mt-1 text-sm text-gray-500">Add your first category to start organising products.</p>

                                        <x-primary-button :href="route('admin.categories.create')" class="mt-5">
                                            Add your first category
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

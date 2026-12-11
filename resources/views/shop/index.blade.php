<x-app-layout>

    <div id="shop-app" class="min-h-screen bg-gray-50" data-shop-endpoint="{{ route('shop.index') }}">

        {{-- Page header --}}
        <div class="border-b border-gray-100 bg-white">
            <div id="shop-header">
                @include('shop.partials.header')
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">

                {{-- Filters --}}
                <aside id="shop-filters" class="space-y-5">
                    @include('shop.partials.filters')
                </aside>

                {{-- Products --}}
                <div id="shop-results" class="min-w-0 scroll-mt-24 outline-none transition-opacity duration-150" tabindex="-1" aria-live="polite" aria-label="Product results">
                    @include('shop.partials.results')
                </div>

            </div>

        </div>

    </div>

</x-app-layout>

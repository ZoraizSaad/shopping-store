<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div id="admin-orders-index" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-endpoint="{{ route('admin.orders.index') }}">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Orders</h1>
                    <p class="mt-2 text-gray-500">Track customer orders and update their status.</p>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white px-5 py-3 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Awaiting action</p>
                    <p id="admin-orders-pending" class="text-2xl font-bold text-amber-600">{{ $pendingCount }}</p>
                </div>
            </div>

            <x-flash-message />

            <div id="admin-orders-filters">
                @include('admin.orders.partials.filters')
            </div>

            <div id="admin-orders-results">
                @include('admin.orders.partials.results')
            </div>

        </div>

    </div>

</x-app-layout>

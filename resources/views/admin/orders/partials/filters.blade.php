<div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

    <div class="flex flex-wrap gap-2">

        <a href="{{ route('admin.orders.index', array_filter(['q' => request('q')])) }}"
            data-admin-orders-link
            class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ ! request('status') ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50' }}">
            All ({{ $orderCount }})
        </a>

        @foreach ($statuses as $status)
            @php $count = $statusCounts[$status] ?? 0; @endphp

            <a href="{{ route('admin.orders.index', array_filter(['status' => $status, 'q' => request('q')])) }}"
                data-admin-orders-link
                class="rounded-full px-3.5 py-1.5 text-xs font-semibold capitalize {{ request('status') === $status ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50' }}">
                {{ $status }} ({{ $count }})
            </a>
        @endforeach

    </div>

    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2" data-admin-orders-search>

        @if (request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif

        <label for="order-search" class="sr-only">Search orders</label>

        <input id="order-search" type="search" name="q" value="{{ request('q') }}"
            data-admin-orders-search-input
            placeholder="Order number, name or email…"
            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400 lg:w-64">

        <x-secondary-button>Search</x-secondary-button>

    </form>

</div>

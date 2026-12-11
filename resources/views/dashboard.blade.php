<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-700">
                        {{ Auth::user()->isAdmin() ? 'Overview' : 'My account' }}
                    </p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900">
                        {{ Auth::user()->isAdmin() ? 'Dashboard' : 'Welcome back, '.Auth::user()->name }}
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ Auth::user()->isAdmin()
                            ? 'Here is what is happening in your store.'
                            : 'Track your orders, revisit products you loved, and manage your account.' }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-secondary-button :href="route('shop.index')">
                        {{ Auth::user()->isAdmin() ? 'View storefront' : 'Browse shop' }}
                    </x-secondary-button>

                    @if (Auth::user()->isAdmin())
                        <x-primary-button :href="route('products.create')">+ Add product</x-primary-button>
                    @else
                        <x-primary-button :href="route('profile.password.edit')">Change password</x-primary-button>
                    @endif
                </div>
            </div>

            <x-flash-message />

            @if (Auth::user()->isAdmin())

                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Products</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $productCount }}</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Categories</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $categoryCount }}</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Orders</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">{{ $orderCount }}</p>
                        <p class="mt-1 text-xs font-medium text-amber-600">{{ $pendingOrderCount }} pending</p>
                    </div>

                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">Revenue</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-3.3 0-6 1.3-6 3s2.7 3 6 3 6 1.3 6 3-2.7 3-6 3m0-12V4m0 16v-2" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-gray-800">Rs. {{ number_format($revenue, 0) }}</p>
                    </div>

                </div>

                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <a href="{{ route('admin.categories.create') }}"
                        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-sm font-semibold text-gray-800">+ Add category</p>
                        <p class="mt-1 text-xs text-gray-500">Create a category or subcategory.</p>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-sm font-semibold text-gray-800">Review orders</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $pendingOrderCount }} orders need attention.</p>
                    </a>

                    <a href="{{ route('users.index') }}"
                        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-sm font-semibold text-gray-800">Manage users</p>
                        <p class="mt-1 text-xs text-gray-500">View registered customer accounts.</p>
                    </a>
                </div>

                @php
                    $chart = collect($revenueChart ?? []);
                    $maxRevenue = max((float) $chart->max('revenue'), 1);
                    $chartW = 600;
                    $chartH = 220;
                    $padL = 44;
                    $padR = 20;
                    $padT = 20;
                    $padB = 34;
                    $plotW = $chartW - $padL - $padR;
                    $plotH = $chartH - $padT - $padB;
                    $points = $chart->values()->map(function ($d, $i) use ($chart, $maxRevenue, $padL, $padT, $plotW, $plotH) {
                        $x = $padL + ($chart->count() > 1 ? ($i / ($chart->count() - 1)) * $plotW : $plotW / 2);
                        $y = $padT + $plotH - (((float) $d['revenue'] / $maxRevenue) * $plotH);
                        return ['x' => round($x, 2), 'y' => round($y, 2), 'd' => $d];
                    });
                    $linePoints = $points->map(fn ($p) => $p['x'].','.$p['y'])->implode(' ');
                    $areaPoints = '';
                    if ($points->isNotEmpty()) {
                        $first = $points->first();
                        $last = $points->last();
                        $baseY = $padT + $plotH;
                        $areaPoints = $first['x'].','.$baseY.' '.$linePoints.' '.$last['x'].','.$baseY;
                    }
                    $yTicks = [0, 0.25, 0.5, 0.75, 1];
                    $totalWeekRevenue = (float) $chart->sum('revenue');
                    $totalWeekOrders = (int) $chart->sum('orders');
                    $statusChart = collect($orderStatusChart ?? []);
                    $maxStatus = max((int) $statusChart->max('count'), 1);
                    $statusColors = [
                        'pending' => ['bar' => 'bg-amber-400', 'dot' => 'bg-amber-400', 'text' => 'text-amber-700', 'soft' => 'bg-amber-50'],
                        'processing' => ['bar' => 'bg-blue-400', 'dot' => 'bg-blue-400', 'text' => 'text-blue-700', 'soft' => 'bg-blue-50'],
                        'shipped' => ['bar' => 'bg-indigo-400', 'dot' => 'bg-indigo-400', 'text' => 'text-indigo-700', 'soft' => 'bg-indigo-50'],
                        'completed' => ['bar' => 'bg-emerald-400', 'dot' => 'bg-emerald-400', 'text' => 'text-emerald-700', 'soft' => 'bg-emerald-50'],
                        'cancelled' => ['bar' => 'bg-rose-400', 'dot' => 'bg-rose-400', 'text' => 'text-rose-700', 'soft' => 'bg-rose-50'],
                    ];
                @endphp

                <div class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-2">

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="flex flex-col gap-4 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Performance</p>
                                <h2 class="mt-1 text-lg font-semibold text-gray-900">Revenue over the last 7 days</h2>
                                <p class="mt-1 text-sm text-gray-500">A quick look at recent sales activity.</p>
                            </div>
                            <div class="flex gap-6">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">7-day revenue</p>
                                    <p class="mt-1 text-xl font-bold text-gray-900">Rs. {{ number_format($totalWeekRevenue, 0) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">Orders</p>
                                    <p class="mt-1 text-xl font-bold text-gray-900">{{ $totalWeekOrders }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-4 pb-4 pt-5 sm:px-6">
                            <div class="relative">
                                <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" class="h-72 w-full sm:h-80" role="img" aria-label="Revenue over the last 7 days">
                                    <defs>
                                        <linearGradient id="revenueFill" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.28" />
                                            <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.02" />
                                        </linearGradient>
                                    </defs>

                                    @foreach ($yTicks as $tick)
                                        @php
                                            $tickValue = $maxRevenue * $tick;
                                            $tickY = $padT + $plotH - ($tick * $plotH);
                                        @endphp
                                        <line x1="{{ $padL }}" y1="{{ $tickY }}" x2="{{ $chartW - $padR }}" y2="{{ $tickY }}" stroke="#eef2f7" stroke-width="1" />
                                        <text x="{{ $padL - 10 }}" y="{{ $tickY + 4 }}" text-anchor="end" font-size="11" fill="#9ca3af">{{ $tickValue >= 1000 ? number_format($tickValue / 1000, 1).'k' : number_format($tickValue, 0) }}</text>
                                    @endforeach

                                    @if ($areaPoints !== '')
                                        <polygon points="{{ $areaPoints }}" fill="url(#revenueFill)"></polygon>
                                        <polyline points="{{ $linePoints }}" fill="none" stroke="#d97706" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></polyline>
                                    @endif

                                    @foreach ($points as $point)
                                        <line x1="{{ $point['x'] }}" y1="{{ $padT }}" x2="{{ $point['x'] }}" y2="{{ $padT + $plotH }}" stroke="#f8fafc" stroke-width="1" />
                                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" fill="#ffffff" stroke="#d97706" stroke-width="2"></circle>
                                        <text x="{{ $point['x'] }}" y="{{ $chartH - 8 }}" text-anchor="middle" font-size="11" fill="#6b7280">{{ $point['d']['short'] }}</text>
                                    @endforeach
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-6 py-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Orders</p>
                            <h2 class="mt-1 text-lg font-semibold text-gray-900">Status breakdown</h2>
                            <p class="mt-1 text-sm text-gray-500">How current orders are distributed.</p>
                        </div>

                        <div class="space-y-4 px-6 py-5">
                            @foreach ($statusChart as $item)
                                @php
                                    $colors = $statusColors[$item['status']] ?? ['bar' => 'bg-gray-400', 'dot' => 'bg-gray-400', 'text' => 'text-gray-700', 'soft' => 'bg-gray-50'];
                                    $width = $orderCount > 0 ? max(($item['count'] / $maxStatus) * 100, $item['count'] > 0 ? 8 : 0) : 0;
                                @endphp
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2">
                                            <span class="h-2.5 w-2.5 rounded-full {{ $colors['dot'] }}"></span>
                                            <span class="text-sm font-medium text-gray-700">{{ $item['label'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-semibold text-gray-900">{{ $item['count'] }}</span>
                                            <span class="text-xs text-gray-400">{{ $orderCount > 0 ? round(($item['count'] / $orderCount) * 100) : 0 }}%</span>
                                        </div>
                                    </div>
                                    <div class="h-2.5 overflow-hidden rounded-full {{ $colors['soft'] }}">
                                        <div class="h-full rounded-full {{ $colors['bar'] }}" style="width: {{ $width }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-100 bg-gray-50/70 px-6 py-4">
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-gray-600">Total orders</span>
                                <span class="font-bold text-gray-900">{{ $orderCount }}</span>
                            </div>
                        </div>
                    </div>

                </div>

            @else

                <div class="mb-8 overflow-hidden rounded-3xl border border-amber-100 bg-gradient-to-br from-amber-50 via-white to-orange-50 shadow-sm">
                    <div class="flex flex-col gap-6 p-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-xl font-bold text-white shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div>
                                <p class="text-lg font-semibold text-gray-900">Good to see you, {{ Auth::user()->name }}</p>
                                <p class="mt-1 max-w-2xl text-sm text-gray-600">
                                    Your personal space for orders, saved picks, and account details.
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-3 text-sm">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1.5 font-medium text-gray-700 ring-1 ring-amber-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        {{ $myOrderCount }} {{ \Illuminate\Support\Str::plural('order', $myOrderCount) }} placed
                                    </span>
                                    <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1.5 font-medium text-gray-700 ring-1 ring-amber-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $recentProducts->count() }} recently viewed
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('orders.index') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-amber-200 hover:text-amber-700">
                                My orders
                            </a>
                            <a href="{{ route('profile.edit') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-amber-200 hover:text-amber-700">
                                Edit profile
                            </a>
                        </div>
                    </div>
                </div>

            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">
                                {{ Auth::user()->isAdmin() ? 'Recent products' : 'Recently viewed' }}
                            </h2>
                            <p class="mt-0.5 text-xs text-gray-500">
                                {{ Auth::user()->isAdmin() ? 'Latest products added to your store.' : 'Pick up right where you left off.' }}
                            </p>
                        </div>

                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                View all
                            </a>
                        @else
                            <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                Browse shop
                            </a>
                        @endif
                    </div>

                    <ul class="divide-y divide-gray-100">

                        @forelse ($recentProducts as $product)

                            <li>
                                <a href="{{ route('shop.show', $product) }}" class="flex items-center gap-4 px-6 py-4 transition hover:bg-amber-50/40">

                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-amber-50 ring-1 ring-gray-100">
                                        <x-product-image :product="$product" class="h-full w-full object-cover" />
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-gray-800">{{ $product->name }}</p>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            {{ $product->category?->name ?? 'Uncategorised' }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-gray-900">Rs. {{ number_format($product->price, 2) }}</p>
                                        <p class="mt-0.5 text-xs {{ $product->stock > 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                            {{ $product->stock > 0 ? 'In stock' : 'Out of stock' }}
                                        </p>
                                    </div>

                                </a>
                            </li>

                        @empty

                            <li class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </div>
                                <p class="mt-4 text-sm font-medium text-gray-800">
                                    {{ Auth::user()->isAdmin() ? 'No products yet' : 'No recently viewed products' }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ Auth::user()->isAdmin() ? 'Add your first product to get started.' : 'Products you open will show up here for easy access.' }}
                                </p>
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('products.create') }}" class="mt-4 inline-flex text-sm font-semibold text-amber-700 hover:text-amber-800">Add your first product</a>
                                @else
                                    <a href="{{ route('shop.index') }}" class="mt-4 inline-flex text-sm font-semibold text-amber-700 hover:text-amber-800">Start browsing</a>
                                @endif
                            </li>

                        @endforelse

                    </ul>

                </div>

                @if (Auth::user()->isAdmin())

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800">Recent orders</h2>
                                <p class="mt-0.5 text-xs text-gray-500">Latest customer orders.</p>
                            </div>
                            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                View all
                            </a>
                        </div>

                        <ul class="divide-y divide-gray-100">

                            @forelse ($recentOrders as $order)

                                <li class="flex items-center gap-3 px-6 py-4">
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="block truncate text-sm font-semibold text-gray-800 hover:text-amber-700">
                                            {{ $order->order_number }}
                                        </a>
                                        <p class="truncate text-xs text-gray-500">
                                            {{ $order->customer_name }} · {{ $order->created_at->format('d M') }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-gray-800">Rs. {{ number_format($order->total, 2) }}</p>
                                        <x-status-badge :order="$order" class="mt-0.5" />
                                    </div>
                                </li>

                            @empty

                                <li class="px-6 py-12 text-center">
                                    <p class="text-sm font-medium text-gray-800">No orders yet</p>
                                    <p class="mt-1 text-sm text-gray-500">Orders will appear here after checkout.</p>
                                </li>

                            @endforelse

                        </ul>

                    </div>

                @else

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800">My recent orders</h2>
                                <p class="mt-0.5 text-xs text-gray-500">Your latest purchases and their status.</p>
                            </div>
                            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                View all
                            </a>
                        </div>

                        <ul class="divide-y divide-gray-100">

                            @forelse ($myOrders as $order)

                                <li class="flex items-center gap-3 px-6 py-4">
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="block truncate text-sm font-semibold text-gray-800 hover:text-amber-700">
                                            {{ $order->order_number }}
                                        </a>
                                        <p class="text-xs text-gray-500">
                                            {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}
                                            · {{ $order->created_at->format('d M Y') }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-gray-800">Rs. {{ number_format($order->total, 2) }}</p>
                                        <x-status-badge :order="$order" class="mt-0.5" />
                                    </div>
                                </li>

                            @empty

                                <li class="px-6 py-12 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <p class="mt-4 text-sm font-medium text-gray-800">No orders yet</p>
                                    <p class="mt-1 text-sm text-gray-500">When you place an order, it will appear here.</p>
                                    <a href="{{ route('shop.index') }}" class="mt-4 inline-flex text-sm font-semibold text-amber-700 hover:text-amber-800">Start shopping</a>
                                </li>

                            @endforelse

                        </ul>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>

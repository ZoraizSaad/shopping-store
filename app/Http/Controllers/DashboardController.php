<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $data = [];

        if ($user->isAdmin()) {
            $data['recentProducts'] = Product::query()
                ->with('category')
                ->latest()
                ->take(5)
                ->get();
            $data['productCount'] = Product::count();
            $data['categoryCount'] = Category::count();
            $data['orderCount'] = Order::count();
            $data['pendingOrderCount'] = Order::where('status', Order::STATUS_PENDING)->count();
            $data['revenue'] = (float) Order::whereNotIn('status', [Order::STATUS_CANCELLED])->sum('total');
            $data['recentOrders'] = Order::query()->latest()->take(5)->get();

            $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
            $revenueByDay = Order::query()
                ->whereNotIn('status', [Order::STATUS_CANCELLED])
                ->where('created_at', '>=', $days->first()->copy())
                ->selectRaw('DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders')
                ->groupByRaw('DATE(created_at)')
                ->orderByRaw('DATE(created_at)')
                ->get()
                ->keyBy('day');

            $data['revenueChart'] = $days->map(function ($date) use ($revenueByDay) {
                $key = $date->toDateString();
                $row = $revenueByDay->get($key);

                return [
                    'label' => $date->format('d M'),
                    'short' => $date->format('D'),
                    'revenue' => (float) ($row->revenue ?? 0),
                    'orders' => (int) ($row->orders ?? 0),
                ];
            })->values();

            $statusCounts = Order::query()
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status');

            $data['orderStatusChart'] = collect(Order::STATUSES)->map(fn ($status) => [
                'status' => $status,
                'label' => ucfirst($status),
                'count' => (int) ($statusCounts[$status] ?? 0),
            ])->values();
        } else {
            $viewedIds = collect((array) $request->session()->get('recently_viewed_products', []))
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->unique()
                ->take(6)
                ->values();

            $data['recentProducts'] = $viewedIds->isNotEmpty()
                ? Product::query()
                    ->active()
                    ->with('category')
                    ->whereIn('id', $viewedIds)
                    ->get()
                    ->sortBy(fn (Product $product) => $viewedIds->search($product->id))
                    ->values()
                : collect();

            $data['myOrders'] = $user->orders()->withCount('items')->latest()->take(5)->get();
            $data['myOrderCount'] = $user->orders()->count();
        }

        return view('dashboard', $data);
    }
}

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

        $data = [
            'recentProducts' => Product::query()
                ->with('category')
                ->latest()
                ->take(5)
                ->get(),
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
        ];

        if ($user->isAdmin()) {
            $data['orderCount'] = Order::count();
            $data['pendingOrderCount'] = Order::where('status', Order::STATUS_PENDING)->count();
            $data['revenue'] = (float) Order::whereNotIn('status', [Order::STATUS_CANCELLED])->sum('total');
            $data['recentOrders'] = Order::query()->latest()->take(5)->get();
        } else {
            $data['myOrders'] = $user->orders()->withCount('items')->latest()->take(5)->get();
            $data['myOrderCount'] = $user->orders()->count();
        }

        return view('dashboard', $data);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Order::query()->withCount('items')->latest();

        if ($request->filled('status') && in_array($request->input('status'), Order::STATUSES, true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));

            $query->where(function ($query) use ($search) {
                $query->where('order_number', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        $statusCounts = Order::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $data = [
            'orders' => $query->paginate(15)->withQueryString(),
            'orderCount' => Order::count(),
            'pendingCount' => (int) ($statusCounts[Order::STATUS_PENDING] ?? 0),
            'statusCounts' => $statusCounts,
            'statuses' => Order::STATUSES,
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'filters' => view('admin.orders.partials.filters', $data)->render(),
                'results' => view('admin.orders.partials.results', $data)->render(),
                'pending' => (string) $data['pendingCount'],
                'url' => $request->fullUrl(),
            ]);
        }

        return view('admin.orders.index', $data);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $order->update(['status' => $validated['status']]);
        $order->refresh();

        $message = 'Order '.$order->order_number.' is now '.$order->status.'.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $order->status,
                'statusLabel' => $order->statusLabel(),
                'badge' => view('components.status-badge', ['order' => $order])->render(),
            ]);
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', $message);
    }
}

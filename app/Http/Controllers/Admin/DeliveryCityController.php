<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeliveryCityRequest;
use App\Models\DeliveryCity;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryCityController extends Controller
{
    public function index(): View
    {
        $cities = DeliveryCity::query()
            ->orderBy('name')
            ->get();

        return view('admin.delivery-cities.index', [
            'cities' => $cities,
            'activeCount' => $cities->where('is_active', true)->count(),
            'freeDeliveryThreshold' => (float) Setting::value(
                'free_delivery_threshold',
                CartService::FREE_SHIPPING_THRESHOLD,
            ),
        ]);
    }

    public function create(): View
    {
        return view('admin.delivery-cities.create');
    }

    public function store(DeliveryCityRequest $request): RedirectResponse
    {
        $city = DeliveryCity::create($request->validated());

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $city->name.' delivery fee was added successfully.');
    }

    public function edit(DeliveryCity $deliveryCity): View
    {
        return view('admin.delivery-cities.edit', [
            'city' => $deliveryCity,
        ]);
    }

    public function update(DeliveryCityRequest $request, DeliveryCity $deliveryCity): RedirectResponse
    {
        $deliveryCity->update($request->validated());

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $deliveryCity->name.' delivery fee was updated successfully.');
    }

    public function destroy(DeliveryCity $deliveryCity): RedirectResponse
    {
        $name = $deliveryCity->name;
        $deliveryCity->delete();

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $name.' delivery fee was deleted successfully.');
    }

    public function updateFreeDelivery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'free_delivery_threshold' => ['required', 'numeric', 'min:0', 'max:10000000'],
        ]);

        Setting::put('free_delivery_threshold', $validated['free_delivery_threshold']);

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', 'Free delivery amount was updated successfully.');
    }
}

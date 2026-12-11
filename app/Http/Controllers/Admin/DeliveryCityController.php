<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeliveryCityRequest;
use App\Http\Requests\UpdateDeliverySettingsRequest;
use App\Models\DeliveryCity;
use App\Models\StoreSetting;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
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
            'freeDeliveryThreshold' => StoreSetting::threshold(
                CartService::FREE_SHIPPING_THRESHOLD,
            ),
        ]);
    }

    public function create(): View
    {
        return view('admin.delivery-cities.create');
    }

    public function store(DeliveryCityRequest $request): RedirectResponse|JsonResponse
    {
        $city = DeliveryCity::create($request->validated());

        $message = $city->name.' delivery fee was added successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('admin.delivery-cities.index'),
            ]);
        }

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $message);
    }

    public function edit(DeliveryCity $deliveryCity): View
    {
        return view('admin.delivery-cities.edit', [
            'city' => $deliveryCity,
        ]);
    }

    public function update(DeliveryCityRequest $request, DeliveryCity $deliveryCity): RedirectResponse|JsonResponse
    {
        $deliveryCity->update($request->validated());

        $message = $deliveryCity->name.' delivery fee was updated successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('admin.delivery-cities.index'),
            ]);
        }

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, DeliveryCity $deliveryCity): RedirectResponse|JsonResponse
    {
        $name = $deliveryCity->name;
        $deliveryCity->delete();

        $message = $name.' delivery fee was deleted successfully.';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $message);
    }

    public function updateFreeDelivery(UpdateDeliverySettingsRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $settings = StoreSetting::query()->first() ?? new StoreSetting;

        $settings->free_delivery_threshold = $validated['free_delivery_threshold'];
        $settings->save();

        $threshold = (float) $settings->free_delivery_threshold;
        $message = 'Free delivery amount was updated successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'freeDeliveryThreshold' => $threshold,
                'freeDeliveryThresholdFormatted' => number_format($threshold),
            ]);
        }

        return redirect()
            ->route('admin.delivery-cities.index')
            ->with('success', $message);
    }
}

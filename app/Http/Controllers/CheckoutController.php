<?php

namespace App\Http\Controllers;

use App\Models\DeliveryCity;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Your cart is empty.', 'redirect' => route('shop.index')], 422);
            }

            return redirect()
                ->route('shop.index')
                ->with('error', 'Your cart is empty. Add a product before checking out.');
        }

        $subtotal = (float) $this->cart->subtotal();
        $freeShippingThreshold = $this->cart->freeShippingThreshold();
        $cities = DeliveryCity::query()->active()->orderBy('name')->get();
        $selectedCityName = old('city');
        $selectedCity = is_string($selectedCityName) && $selectedCityName !== ''
            ? $cities->firstWhere('name', $selectedCityName)
            : null;

        $shipping = $subtotal >= $freeShippingThreshold
            ? 0.0
            : ($selectedCity
                ? (float) $selectedCity->delivery_cost
                : ($cities->isEmpty() ? (float) $this->cart->shipping() : null));
        $total = $subtotal + (float) ($shipping ?? 0);

        return view('checkout.index', [
            'items' => $this->cart->items(),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'cities' => $cities,
            'cityCosts' => $cities->mapWithKeys(
                fn (DeliveryCity $city) => [$city->name => (float) $city->delivery_cost],
            ),
            'freeShippingThreshold' => $freeShippingThreshold,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($this->cart->isEmpty()) {
            $message = 'Your cart is empty.';

            if ($request->wantsJson()) {
                return response()->json(['message' => $message, 'redirect' => route('shop.index')], 422);
            }

            return redirect()
                ->route('shop.index')
                ->with('error', $message);
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => $this->cityRules(),
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cod'],
        ]);

        $order = DB::transaction(function () use ($request, $validated) {
            // Always lock inventory in the same order so simultaneous checkouts
            // cannot both claim the last item and cannot deadlock each other.
            $items = $this->cart->items()
                ->sortBy(fn (array $item) => ($item['product']->getKey() * 1000000) + ($item['size']?->getKey() ?? 0))
                ->values();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty or the products are no longer available.',
                ]);
            }

            $subtotal = (float) $items->sum('line_total');
            $shipping = $subtotal >= $this->cart->freeShippingThreshold()
                ? 0.0
                : $this->deliveryCostForCity($validated['city'] ?? null);

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => Order::generateNumber(),
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment_method'],
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($items as $item) {
                $quantity = (int) $item['quantity'];
                $sizeName = null;

                $product = Product::query()
                    ->active()
                    ->lockForUpdate()
                    ->find($item['product']->getKey());

                if (! $product || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => $item['product']->name.' no longer has enough stock. Please update your cart.',
                    ]);
                }

                if ($item['size']) {
                    $size = ProductSize::query()
                        ->whereKey($item['size']->getKey())
                        ->where('product_id', $product->getKey())
                        ->lockForUpdate()
                        ->first();

                    if (! $size || $size->stock < $quantity) {
                        throw ValidationException::withMessages([
                            'cart' => $item['product']->name.' in size '.$item['size']->name.' no longer has enough stock. Please update your cart.',
                        ]);
                    }

                    $affected = ProductSize::query()
                        ->whereKey($size->getKey())
                        ->where('stock', '>=', $quantity)
                        ->decrement('stock', $quantity);

                    if ($affected === 0) {
                        throw ValidationException::withMessages([
                            'cart' => $item['product']->name.' in size '.$size->name.' just sold out. Please update your cart.',
                        ]);
                    }

                    $sizeName = $size->name;
                }

                // Conditional update is the final guard: stock can never go below zero.
                $affected = Product::query()
                    ->whereKey($product->getKey())
                    ->where('stock', '>=', $quantity)
                    ->decrement('stock', $quantity);

                if ($affected === 0) {
                    throw ValidationException::withMessages([
                        'cart' => $item['product']->name.' just sold out. Please update your cart.',
                    ]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'size_id' => $item['size']?->getKey(),
                    'product_name' => $product->name,
                    'size' => $sizeName,
                    'product_image' => $product->image,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->price * $quantity,
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        $redirect = route('orders.show', $order);
        $message = 'Order '.$order->order_number.' placed successfully. Thank you for shopping with us!';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => $redirect,
                'order_number' => $order->order_number,
            ]);
        }

        return redirect($redirect)->with('success', $message);
    }

    private function cityRules(): array
    {
        if (! DeliveryCity::query()->active()->exists()) {
            return ['nullable', 'string', 'max:120'];
        }

        return [
            'required',
            'string',
            'max:120',
            Rule::exists('delivery_cities', 'name')->where(
                fn ($query) => $query->where('is_active', true),
            ),
        ];
    }

    private function deliveryCostForCity(?string $cityName): float
    {
        if (is_string($cityName) && $cityName !== '') {
            $city = DeliveryCity::query()
                ->active()
                ->where('name', $cityName)
                ->first();

            if ($city) {
                return (float) $city->delivery_cost;
            }
        }

        return (float) CartService::SHIPPING_FLAT;
    }
}
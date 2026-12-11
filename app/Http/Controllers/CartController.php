<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        return view('cart.index', $this->viewData());
    }

    /**
     * Small cart summary used by the navbar mini-cart dropdown.
     */
    public function mini(): JsonResponse
    {
        return response()->json([
            'count' => $this->cart->count(),
            'html' => view('cart.partials.mini', [
                'items' => $this->cart->items(),
                'subtotal' => $this->cart->subtotal(),
            ])->render(),
        ]);
    }

    public function add(AddToCartRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validated();

        $quantity = (int) ($validated['quantity'] ?? 1);
        $size = null;

        if ($product->sizes()->exists()) {
            if (empty($validated['size_id'])) {
                return $this->error($request, 'Please choose a size for '.$product->name.'.');
            }

            $size = $product->sizes()->find($validated['size_id']);

            if (! $size) {
                return $this->error($request, 'The selected size is no longer available.');
            }

            if ($size->stock < 1) {
                return $this->error($request, $product->name.' in size '.$size->name.' is out of stock.');
            }
        }

        $added = $this->cart->add($product, $size, $quantity);

        if (! $added) {
            return $this->error($request, 'There is not enough stock available for '.$product->name.'.');
        }

        $buyNow = $request->boolean('buy_now');
        $message = $buyNow
            ? $product->name.' is ready for checkout.'
            : $product->name.' was added to your cart.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'cartCount' => $this->cart->count(),
                'subtotal' => $this->cart->subtotal(),
                'redirect' => $buyNow ? route('checkout.index') : null,
            ]);
        }

        if ($buyNow) {
            return redirect()
                ->route('checkout.index')
                ->with('success', $message);
        }

        return back()->with('success', $message);
    }

    public function update(UpdateCartRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $lineKey = $validated['line_key'] ?? $this->cart->lineKey($product->getKey());
        $line = $this->cart->raw()[$lineKey] ?? null;

        if (! $line || $line['product_id'] !== $product->getKey()) {
            abort(404);
        }

        $this->cart->update($lineKey, (int) $validated['quantity']);

        $message = 'Your cart was updated.';

        if ($request->wantsJson()) {
            return $this->cartJson($message);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $message);
    }

    public function remove(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $lineKey = $request->string('line_key')->toString() ?: $this->cart->lineKey($product->getKey());
        $line = $this->cart->raw()[$lineKey] ?? null;

        if (! $line || $line['product_id'] !== $product->getKey()) {
            abort(404);
        }

        $this->cart->remove($lineKey);

        $name = $product->name;

        if ($line['size_id']) {
            $sizeName = $product->sizes()->whereKey($line['size_id'])->value('name');
            $name .= $sizeName ? ' ('.$sizeName.')' : '';
        }

        $message = $name.' was removed from your cart.';

        if ($request->wantsJson()) {
            return $this->cartJson($message);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $message);
    }

    public function clear(Request $request): RedirectResponse|JsonResponse
    {
        $this->cart->clear();

        $message = 'Your cart is now empty.';

        if ($request->wantsJson()) {
            return $this->cartJson($message);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $message);
    }

    private function cartJson(string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'cartCount' => $this->cart->count(),
            'subtotal' => $this->cart->subtotal(),
            'html' => view('cart.partials.content', $this->viewData())->render(),
        ]);
    }

    private function error(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('error', $message);
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(): array
    {
        return [
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
            'shipping' => $this->cart->shipping(),
            'total' => $this->cart->total(),
            'freeShippingRemaining' => $this->cart->freeShippingRemaining(),
            'freeShippingThreshold' => $this->cart->freeShippingThreshold(),
        ];
    }
}

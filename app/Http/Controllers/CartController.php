<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
            'shipping' => $this->cart->shipping(),
            'total' => $this->cart->total(),
            'freeShippingRemaining' => $this->cart->freeShippingRemaining(),
            'freeShippingThreshold' => $this->cart->freeShippingThreshold(),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'size_id' => ['nullable', 'integer', 'min:1'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $size = null;

        if ($product->sizes()->exists()) {
            if (empty($validated['size_id'])) {
                return back()->with('error', 'Please choose a size for '.$product->name.'.');
            }

            $size = $product->sizes()->find($validated['size_id']);

            if (! $size) {
                return back()->with('error', 'The selected size is no longer available.');
            }

            if ($size->stock < 1) {
                return back()->with('error', $product->name.' in size '.$size->name.' is out of stock.');
            }
        }

        $added = $this->cart->add($product, $size, $quantity);

        if (! $added) {
            return back()->with('error', 'There is not enough stock available for '.$product->name.'.');
        }

        if ($request->boolean('buy_now')) {
            return redirect()
                ->route('checkout.index')
                ->with('success', $product->name.' is ready for checkout.');
        }

        return back()->with('success', $product->name.' was added to your cart.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
            'line_key' => ['nullable', 'string', 'max:64'],
        ]);

        $lineKey = $validated['line_key'] ?? $this->cart->lineKey($product->getKey());
        $line = $this->cart->raw()[$lineKey] ?? null;

        if (! $line || $line['product_id'] !== $product->getKey()) {
            abort(404);
        }

        $this->cart->update($lineKey, (int) $validated['quantity']);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Your cart was updated.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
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

        return redirect()
            ->route('cart.index')
            ->with('success', $name.' was removed from your cart.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Your cart is now empty.');
    }
}

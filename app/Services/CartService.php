<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Setting;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart.items';

    public const SHIPPING_FLAT = 200;

    public const FREE_SHIPPING_THRESHOLD = 5000;

    public function freeShippingThreshold(): float
    {
        return (float) Setting::value('free_delivery_threshold', self::FREE_SHIPPING_THRESHOLD);
    }

    /**
     * @return array<string, array{product_id: int, size_id: int|null, quantity: int}>
     */
    public function raw(): array
    {
        $raw = session()->get(self::SESSION_KEY, []);
        $normalized = [];

        foreach ($raw as $key => $line) {
            if (is_array($line)) {
                $normalized[(string) $key] = [
                    'product_id' => (int) ($line['product_id'] ?? 0),
                    'size_id' => isset($line['size_id']) ? (int) $line['size_id'] : null,
                    'quantity' => (int) ($line['quantity'] ?? 0),
                ];

                continue;
            }

            // Migrate the original cart format (product id => quantity).
            $normalized[(string) $key] = [
                'product_id' => (int) $key,
                'size_id' => null,
                'quantity' => (int) $line,
            ];
        }

        return $normalized;
    }

    /**
     * @return Collection<int, array{key: string, product: Product, size: ProductSize|null, quantity: int, line_total: float, available: int}>
     */
    public function items(): Collection
    {
        $raw = array_filter($this->raw(), fn (array $line) => $line['quantity'] > 0 && $line['product_id'] > 0);

        if ($raw === []) {
            return collect();
        }

        $products = Product::query()
            ->active()
            ->with('sizes')
            ->whereIn('id', collect($raw)->pluck('product_id')->unique()->all())
            ->get()
            ->keyBy('id');

        return collect($raw)
            ->map(function (array $line, string $key) use ($products) {
                $product = $products->get($line['product_id']);

                if (! $product) {
                    return null;
                }

                $size = null;

                if ($line['size_id']) {
                    $size = $product->sizes->firstWhere('id', $line['size_id']);

                    if (! $size) {
                        return null;
                    }
                } elseif ($product->sizes->isNotEmpty()) {
                    return null;
                }

                $available = $size ? $size->stock : $product->stock;

                return [
                    'key' => $key,
                    'product' => $product,
                    'size' => $size,
                    'quantity' => $line['quantity'],
                    'line_total' => (float) $product->price * $line['quantity'],
                    'available' => $available,
                ];
            })
            ->filter()
            ->values();
    }

    public function add(Product $product, ?ProductSize $size, int $quantity = 1): bool
    {
        if ($size && $size->product_id !== $product->getKey()) {
            return false;
        }

        $available = $size ? $size->stock : $product->stock;

        if ($available < 1) {
            return false;
        }

        $key = $this->lineKey($product->getKey(), $size?->getKey());
        $cart = $this->raw();
        $current = (int) ($cart[$key]['quantity'] ?? 0);
        $quantity = max(1, $quantity);
        $newQuantity = min($current + $quantity, $available);

        if ($newQuantity <= $current) {
            return false;
        }

        $cart[$key] = [
            'product_id' => $product->getKey(),
            'size_id' => $size?->getKey(),
            'quantity' => $newQuantity,
        ];

        session()->put(self::SESSION_KEY, $cart);

        return true;
    }

    public function update(string $lineKey, int $quantity): void
    {
        $cart = $this->raw();

        if (! array_key_exists($lineKey, $cart)) {
            return;
        }

        if ($quantity < 1) {
            unset($cart[$lineKey]);
            session()->put(self::SESSION_KEY, $cart);

            return;
        }

        $line = $cart[$lineKey];
        $product = Product::query()
            ->active()
            ->with('sizes')
            ->find($line['product_id']);

        if (! $product) {
            unset($cart[$lineKey]);
            session()->put(self::SESSION_KEY, $cart);

            return;
        }

        $size = $line['size_id']
            ? $product->sizes->firstWhere('id', $line['size_id'])
            : null;

        if ($line['size_id'] && ! $size) {
            unset($cart[$lineKey]);
            session()->put(self::SESSION_KEY, $cart);

            return;
        }

        $available = $size ? $size->stock : $product->stock;

        if ($available < 1) {
            unset($cart[$lineKey]);
        } else {
            $cart[$lineKey]['quantity'] = min($quantity, $available);
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(string $lineKey): void
    {
        $cart = $this->raw();
        unset($cart[$lineKey]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return (int) collect($this->raw())->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('line_total');
    }

    public function shipping(): float
    {
        $subtotal = $this->subtotal();

        if ($subtotal <= 0 || $subtotal >= $this->freeShippingThreshold()) {
            return 0;
        }

        return (float) self::SHIPPING_FLAT;
    }

    public function total(): float
    {
        return $this->subtotal() + $this->shipping();
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }

    public function freeShippingRemaining(): float
    {
        return max(0, $this->freeShippingThreshold() - $this->subtotal());
    }

    public function lineKey(int $productId, ?int $sizeId = null): string
    {
        return $sizeId ? $productId.':'.$sizeId : (string) $productId;
    }
}

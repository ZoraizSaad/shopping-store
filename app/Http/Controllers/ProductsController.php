<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductsController extends Controller
{
    // return view obj display products
    public function index(): View
    {
        // latest  order record by newest first(Select)
        $products = Product::query()
            ->with(['category', 'sizes'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->paginate(10);

        return view('products.index', compact('products')); // associative arr
    }

    public function create(): View
    {
        return view('products.create', [
            'categories' => Category::query()
                ->with('children')
                ->topLevel()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $sizes = $validated['sizes'] ?? [];
        $sizesPresent = $request->boolean('sizes_present');

        unset($validated['sizes'], $validated['sizes_present']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['stock'] = $sizesPresent && $sizes !== []
            ? (int) collect($sizes)->sum('stock')
            : ($validated['stock'] ?? 0);
        $validated['is_featured'] = $validated['is_featured'] ?? false;
        $validated['is_active'] = $validated['is_active'] ?? true;

        // add
        $product = Product::create($validated);

        if ($sizesPresent) {
            $this->syncSizes($product, $sizes);
        }

        $message = $product->name.' was added successfully!';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('products.index'),
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', $message);
    }

    // Route model binding takes id from the url and automatically fetch that id data
    public function edit(Product $product): View
    {
        $product->load('sizes');

        return view('products.edit', [
            'product' => $product,
            'categories' => Category::query()
                ->with('children')
                ->topLevel()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    // - $product: Contains the existing product retrieved through Route Model Binding.
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $sizes = $validated['sizes'] ?? [];
        $sizesPresent = $request->boolean('sizes_present');

        unset($validated['sizes'], $validated['sizes_present']);

        if ($request->hasFile('image')) {
            if ($product->image && ! str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if (! array_key_exists('stock', $validated)) {
            unset($validated['stock']);
        } elseif ($sizesPresent && $sizes !== []) {
            $validated['stock'] = (int) collect($sizes)->sum('stock');
        }

        $product->update($validated);

        if ($sizesPresent) {
            $this->syncSizes($product, $sizes);
        }

        $message = $product->name.' was updated successfully!';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('products.index'),
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        if ($product->image && ! str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        $message = $name.' was deleted successfully!';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('products.index')
            ->with('success', $message);
    }

    /**
     * Keep the product's total stock in sync with its per-size inventory.
     *
     * @param  array<int, array{name: string, stock: int|string}>  $sizes
     */
    private function syncSizes(Product $product, array $sizes): void
    {
        $keptIds = [];

        foreach (array_values($sizes) as $index => $size) {
            $name = trim((string) ($size['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $record = $product->sizes()->updateOrCreate(
                ['name' => $name],
                ['stock' => max(0, (int) ($size['stock'] ?? 0)), 'sort_order' => $index],
            );

            $keptIds[] = $record->getKey();
        }

        $product->sizes()->whereNotIn('id', $keptIds)->delete();

        if ($keptIds !== []) {
            $product->update(['stock' => (int) $product->sizes()->sum('stock')]);
        }
    }
}

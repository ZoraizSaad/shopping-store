<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->topLevel()
            ->with([
                'children' => fn ($query) => $query->orderBy('sort_order')->orderBy('name'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
            'topLevelCount' => $categories->count(),
            'subcategoryCount' => Category::whereNotNull('parent_id')->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'parents' => Category::query()->topLevel()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? $validated['name']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $category = Category::create($validated);

        $message = $category->name.' category was created successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('admin.categories.index'),
            ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', $message);
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'parents' => Category::query()
                ->topLevel()
                ->whereKeyNot($category->getKey())
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse|JsonResponse
    {
        if ($category->children()->exists() && $request->filled('parent_id')) {
            $message = 'A category with subcategories cannot become a subcategory.';

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                    'errors' => ['parent_id' => [$message]],
                ], 422);
            }

            return back()
                ->withErrors(['parent_id' => $message])
                ->withInput();
        }

        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($category->image && ! str_starts_with($category->image, 'http')) {
                Storage::disk('public')->delete($category->image);
            }

            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $validated['slug'] = $this->uniqueSlug(
            $validated['slug'] ?? $validated['name'],
            $category,
        );

        $category->update($validated);

        $message = $category->name.' category was updated successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('admin.categories.index'),
            ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, Category $category): RedirectResponse|JsonResponse
    {
        if ($category->products()->exists()) {
            $message = 'Move or delete the products in '.$category->name.' before deleting it.';

            if ($request->wantsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()
                ->route('admin.categories.index')
                ->with('error', $message);
        }

        $hasChildren = $category->children()->exists();

        if ($category->image && ! str_starts_with($category->image, 'http')) {
            Storage::disk('public')->delete($category->image);
        }

        $category->children()->update(['parent_id' => null]);

        $name = $category->name;
        $category->delete();

        $message = $name.' category was deleted successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'reload' => $hasChildren,
            ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', $message);
    }

    private function uniqueSlug(string $value, ?Category $ignore = null): string
    {
        $base = Str::slug($value) ?: 'category';
        $slug = $base;
        $suffix = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}

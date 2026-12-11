<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHomepageFeaturesRequest;
use App\Models\HomepageFeature;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomepageFeatureController extends Controller
{
    public function edit(): View
    {
        return view('admin.features.edit', [
            'features' => HomepageFeature::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function update(UpdateHomepageFeaturesRequest $request): RedirectResponse|JsonResponse
    {
        foreach ($request->validated('features') as $data) {
            HomepageFeature::query()
                ->whereKey($data['id'])
                ->update([
                    'icon' => $data['icon'],
                    'title' => $data['title'],
                    'description' => $data['description'],
                ]);
        }

        $message = 'Homepage feature cards were updated successfully.';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('admin.features.edit')
            ->with('success', $message);
    }
}

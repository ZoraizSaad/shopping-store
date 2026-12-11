<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHeroRequest;
use App\Services\HeroService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class HeroController extends Controller
{
    public function __construct(private readonly HeroService $hero) {}

    public function edit(): View
    {
        return view('admin.hero.edit', [
            'hero' => $this->hero->content(),
        ]);
    }

    public function update(UpdateHeroRequest $request): RedirectResponse|JsonResponse
    {
        /** @var UploadedFile|null $image */
        $image = $request->file('hero_image');

        $this->hero->update(
            $request->validated(),
            $image,
            $request->boolean('remove_hero_image'),
        );

        $message = 'Homepage hero updated successfully.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'image_url' => $this->hero->content()['image_url'],
            ]);
        }

        return redirect()
            ->route('admin.hero.edit')
            ->with('success', $message);
    }
}

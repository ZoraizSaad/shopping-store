<?php

namespace App\Services;

use App\Models\HeroSetting;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class HeroService
{
    public const DEFAULT_IMAGE = '/images/hero-shopping.jpg';

    private const DEFAULTS = [
        'badge' => 'New arrivals just landed',
        'title' => 'Shop the latest.',
        'title_accent' => 'Love what you find.',
        'description' => "Discover quality products at prices you'll love.",
        'primary_label' => 'Shop Now',
        'primary_url' => '/shop',
        'secondary_label' => 'Create an account',
        'secondary_auth_label' => 'Go to Dashboard',
        'trust_1' => 'Secure checkout',
        'trust_2' => 'Easy returns',
    ];

    public function content(): array
    {
        $hero = HeroSetting::query()->first();

        return [
            // here's null safe is used to aviod error if value is null
            'badge' => $hero?->badge ?? self::DEFAULTS['badge'],
            'title' => $hero?->title ?? self::DEFAULTS['title'],
            'title_accent' => $hero?->title_accent ?? self::DEFAULTS['title_accent'],
            'description' => $hero?->description ?? self::DEFAULTS['description'],
            'primary_label' => $hero?->primary_label ?? self::DEFAULTS['primary_label'],
            'primary_url' => $hero?->primary_url ?? self::DEFAULTS['primary_url'],
            'secondary_label' => $hero?->secondary_label ?? self::DEFAULTS['secondary_label'],
            'secondary_auth_label' => $hero?->secondary_auth_label ?? self::DEFAULTS['secondary_auth_label'],
            'trust_1' => $hero?->trust_1 ?? self::DEFAULTS['trust_1'],
            'trust_2' => $hero?->trust_2 ?? self::DEFAULTS['trust_2'],
            // calling the method imageurl of hero service
            'image_url' => $this->imageUrl($hero?->image),
            'has_custom_image' => filled($hero?->image),
        ];
    }

    public function update(array $data, ?UploadedFile $image = null, bool $removeImage = false): void
    {
        $hero = HeroSetting::query()->first() ?? new HeroSetting;

        $oldImage = $hero->image;

        if ($image) {
            $this->deleteImage($oldImage);

            $hero->image = $image->store('hero', 'public');
        } elseif ($removeImage) {
            $this->deleteImage($oldImage);

            $hero->image = null;
        }

        $hero->fill([
            'badge' => $data['hero_badge'] ?? '',
            'title' => $data['hero_title'] ?? '',
            'title_accent' => $data['hero_title_accent'] ?? '',
            'description' => $data['hero_description'] ?? '',
            'primary_label' => $data['hero_primary_label'] ?? '',
            'primary_url' => $data['hero_primary_url'] ?? '/shop',
            'secondary_label' => $data['hero_secondary_label'] ?? '',
            'secondary_auth_label' => $data['hero_secondary_auth_label'] ?? '',
            'trust_1' => $data['hero_trust_1'] ?? '',
            'trust_2' => $data['hero_trust_2'] ?? '',
        ]);

        $hero->save();
    }

    public function imageUrl(?string $image): string
    {
        if (! filled($image)) {
            return self::DEFAULT_IMAGE;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($image);
    }

    private function deleteImage(?string $image): void
    {
        if (filled($image)) {
            Storage::disk('public')->delete($image);
        }
    }
}

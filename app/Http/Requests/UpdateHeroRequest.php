<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'hero_badge' => ['required', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:120'],
            'hero_title_accent' => ['nullable', 'string', 'max:120'],
            'hero_description' => ['nullable', 'string', 'max:500'],

            'hero_primary_label' => ['required', 'string', 'max:40'],
            'hero_primary_url' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || ! preg_match('#^(https?://|/(?!/))#i', $value)) {
                        $fail('Enter a valid URL or path like /shop.');
                    }
                },
            ],

            'hero_secondary_label' => ['required', 'string', 'max:60'],
            'hero_secondary_auth_label' => ['required', 'string', 'max:60'],
            'hero_trust_1' => ['nullable', 'string', 'max:60'],
            'hero_trust_2' => ['nullable', 'string', 'max:60'],

            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_hero_image' => ['nullable', 'boolean'],
        ];
    }
}

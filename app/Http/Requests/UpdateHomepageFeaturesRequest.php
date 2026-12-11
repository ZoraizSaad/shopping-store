<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomepageFeaturesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'features' => ['required', 'array', 'min:1'],
            'features.*.id' => ['required', 'integer', 'distinct', 'exists:homepage_features,id'],
            'features.*.icon' => ['required', Rule::in(['truck', 'shield', 'returns'])],
            'features.*.title' => ['required', 'string', 'max:80'],
            'features.*.description' => ['required', 'string', 'max:200'],
        ];
    }
}

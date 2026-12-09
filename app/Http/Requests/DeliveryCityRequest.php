<?php

namespace App\Http\Requests;

use App\Models\DeliveryCity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeliveryCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
        ]);
    }

    public function rules(): array
    {
        /** @var DeliveryCity|null $deliveryCity */
        $deliveryCity = $this->route('delivery_city');

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('delivery_cities', 'name')->ignore($deliveryCity?->id),
            ],
            'delivery_cost' => ['required', 'numeric', 'min:0', 'max:100000'],
            'is_active' => ['boolean'],
        ];
    }
}

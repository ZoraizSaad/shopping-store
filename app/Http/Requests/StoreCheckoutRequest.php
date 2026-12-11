<?php

namespace App\Http\Requests;

use App\Models\DeliveryCity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => $this->cityRules(),
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cod'],
        ];
    }

    private function cityRules(): array
    {
        if (! DeliveryCity::query()->active()->exists()) {
            return ['nullable', 'string', 'max:120'];
        }

        return [
            'required',
            'string',
            'max:120',
            Rule::exists('delivery_cities', 'name')->where(
                fn ($query) => $query->where('is_active', true),
            ),
        ];
    }
}

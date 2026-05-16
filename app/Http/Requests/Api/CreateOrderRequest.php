<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_address' => ['nullable', 'array'],
            'shipping_address.street' => ['nullable', 'string'],
            'shipping_address.city' => ['nullable', 'string'],
            'shipping_address.state' => ['nullable', 'string'],
            'shipping_address.country' => ['nullable', 'string'],
            'shipping_address.postal_code' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'array'],
            'customer_email' => ['nullable', 'email'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'shipping_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

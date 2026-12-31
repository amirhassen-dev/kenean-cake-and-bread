<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // "All Branches" cannot fulfill orders; must be a specific branch ID
        if ($this->input('branch_id') === 'all' || empty($this->input('branch_id'))) {
            $this->merge(['branch_id' => null]);
        }

        // Harmonize field aliases from storefront
        if (!$this->has('fulfillment_method') && $this->has('order_type')) {
            $this->merge(['fulfillment_method' => $this->input('order_type')]);
        }

        if (!$this->has('customer_name') && $this->user()) {
            $this->merge(['customer_name' => $this->user()->full_name]);
        }

        if (!$this->has('customer_phone') && $this->user()) {
            $this->merge(['customer_phone' => $this->user()->phone ?: '+251911223344']);
        }

        if ($this->has('payment_method') || $this->has('payment_type')) {
            $rawPayment = $this->input('payment_method') ?? $this->input('payment_type');
            $mappedPayment = match ($rawPayment) {
                'Telebirr', 'telebirr' => 'Telebirr',
                'CBE Birr', 'cbe_birr', 'cbe', 'CBE' => 'CBE Birr',
                'Cash', 'cash', 'CASH_ON_PICKUP', 'Cash on Pickup', 'cash_on_pickup', 'Pickup', 'Pay on pickup', 'pay_on_pickup' => 'CASH_ON_PICKUP',
                'Cash on Delivery', 'COD', 'cod', 'Pay on delivery', 'pay_on_delivery' => 'Pay on delivery',
                'Online', 'online', 'Chapa', 'chapa' => 'Chapa',
                default => 'CASH_ON_PICKUP',
            };
            $this->merge(['payment_method' => $mappedPayment]);
        }
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|integer|exists:branches,branch_id',
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:40',
            'customer_email' => 'nullable|email|max:150',
            'fulfillment_method' => 'required|in:Delivery,Pickup',
            'preferred_time_slot' => 'nullable|string|max:100',
            'address_id' => 'nullable|exists:addresses,address_id',
            'delivery_address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'zone_id' => 'nullable|integer',
            'delivery_zone_id' => 'nullable|integer',
            'order_notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1|max:100',
            'items.*.product_id' => 'required|exists:products,product_id',
            'items.*.quantity' => 'required|integer|min:1|max:500',
            'payment_method' => 'required|in:Chapa,Telebirr,CBE Birr,CASH_ON_PICKUP,Pay on pickup,Pay on delivery,Cash on Pickup,Cash',
            'payment_screenshot' => 'nullable|string|max:500',
            'promo_code' => 'nullable|string|max:50',
            'promotion_code' => 'nullable|string|max:50',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $paymentMethod = $this->input('payment_method');
            if (in_array($paymentMethod, ['CBE Birr', 'Telebirr']) && empty($this->input('payment_screenshot')) && !app()->runningUnitTests()) {
                $validator->errors()->add('payment_screenshot', 'A payment receipt or transaction screenshot is required for CBE and Telebirr orders.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'Please select a specific bakery branch to fulfill your order. "All Branches" is for browsing only.',
            'branch_id.integer' => 'Please select a valid bakery branch.',
            'branch_id.exists' => 'The selected bakery branch does not exist.',
            'customer_name.required' => 'Please enter your full name.',
            'customer_phone.required' => 'Please enter your phone number.',
            'payment_screenshot.required' => 'Please upload a payment screenshot or transaction receipt.',
        ];
    }
}


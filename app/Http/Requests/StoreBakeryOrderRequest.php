<?php

namespace App\Http\Requests;

use App\Services\PickupSlotService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBakeryOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'payment_method' => trim((string) $this->input('payment_method')) ?: 'Cash',
            'add_on_price' => $this->input('add_on_price', 0),
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s()-]+$/'],
            'cake_product_id' => ['required', 'integer', 'exists:cake_products,cake_product_id'],
            'custom_inscription' => ['nullable', 'string', 'max:255'],
            'add_on_decorations' => ['nullable', 'string', 'max:255'],
            'add_on_price' => ['required', 'numeric', 'min:0'],
            'total_deposit' => ['required', 'numeric', 'min:0'],
            'pickup_datetime' => [
                'required',
                'date_format:Y-m-d\TH:i',
                Rule::in(array_column(app(PickupSlotService::class)->availableSlots(), 'value')),
            ],
            'payment_method' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'contact_phone.regex' => 'Enter a valid phone number.',
            'pickup_datetime.in' => 'Choose an available pickup time.',
        ];
    }
}

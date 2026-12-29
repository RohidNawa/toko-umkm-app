<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'address_id' => [
                'required',
                'integer',
                Rule::exists('user_addresses', 'id')->where('user_id', $this->user()->id),
            ],
            'couriers' => ['required', 'array', 'min:1'],
            'couriers.*' => ['required', 'integer', 'exists:couriers,id'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['midtrans', 'manual_transfer'])],
        ];
    }
}

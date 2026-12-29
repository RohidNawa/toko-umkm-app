<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreShippingRateRequest extends FormRequest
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
            'courier_id' => ['required', 'integer', 'exists:couriers,id'],
            'origin_city_id' => ['required', 'integer', 'min:1'],
            'destination_city_id' => ['required', 'integer', 'min:1'],
            'cost_per_kg' => ['required', 'numeric', 'min:0'],
        ];
    }
}

<?php

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductPromoRequest extends FormRequest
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
            'promo_type' => ['required', Rule::in(['fixed', 'percent'])],
            'promo_value' => ['required', 'numeric', 'gt:0'],
            'promo_start_at' => ['required', 'date'],
            'promo_end_at' => ['required', 'date', 'after:promo_start_at'],
        ];
    }
}

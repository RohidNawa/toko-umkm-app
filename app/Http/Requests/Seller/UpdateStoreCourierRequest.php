<?php

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStoreCourierRequest extends FormRequest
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
            'courier_ids' => ['required', 'array', 'min:1'],
            'courier_ids.*' => [
                'required',
                'integer',
                Rule::exists('couriers', 'id')->where('is_active', true),
            ],
        ];
    }
}

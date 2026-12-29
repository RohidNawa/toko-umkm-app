<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlatformSettingRequest extends FormRequest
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
            'platform_name' => ['required', 'string', 'max:100'],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:30'],
            'payment_expiry_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'auto_complete_days' => ['required', 'integer', 'min:1', 'max:30'],
            'min_withdrawal_amount' => ['required', 'numeric', 'min:10000'],
        ];
    }
}

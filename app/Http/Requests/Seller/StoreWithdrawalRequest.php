<?php

namespace App\Http\Requests\Seller;

use App\Models\PlatformSetting;
use Illuminate\Foundation\Http\FormRequest;

class StoreWithdrawalRequest extends FormRequest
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
        $minPayout = (float) PlatformSetting::getValue('min_withdrawal_amount', 50000);
        $available = (float) ($this->user()->store?->available_balance ?? 0);

        return [
            'amount' => ['required', 'numeric', "min:{$minPayout}", "max:{$available}"],
            'notes' => ['nullable', 'string', 'max:500'],
            'current_password' => ['required', 'current_password'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\CurrencyRate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CurrencyRateStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'currency' => 'required|string|size:3',
            'rate' => 'required|numeric|min:0',
            'rate_date' => 'required|date',
        ];
    }
}

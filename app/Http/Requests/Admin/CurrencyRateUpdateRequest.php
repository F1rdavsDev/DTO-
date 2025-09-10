<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\CurrencyRate;

class CurrencyRateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'currency' => [
                'required',
                'string',
                'size:3',
            ],
            'rate' => 'required|numeric|min:0.0001',
            'rate_date' => 'required|date',
        ];
    }
}

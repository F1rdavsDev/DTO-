<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TranslationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => 'required|string|unique:translations,key',
            'value' => 'required|string',
            'locale' => 'required|string|exists:languages,prefix',
            'is_active' => 'boolean',
        ];
    }
}

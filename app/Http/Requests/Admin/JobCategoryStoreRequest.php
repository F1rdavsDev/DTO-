<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Language;

class JobCategoryStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'is_active' => ['required', 'boolean'],
        ];

        $locales = Language::where('is_active', true)->pluck('prefix')->toArray();

        foreach ($locales as $locale) {
            $rules["{$locale}.name"] = ['required', 'string'];
            $rules["{$locale}.slug"] = ['nullable', 'string'];
        }

        return $rules;
    }
}

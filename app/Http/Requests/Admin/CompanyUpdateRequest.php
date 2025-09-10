<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => 'required|string',
            'name' => 'required|string|max:255',
            'website' => 'nullable|url',
            'address' => 'nullable|string',
            'logo' => 'nullable|image',
        ];
    }
}

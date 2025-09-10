<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class JobApplicationStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cover_letter' => 'nullable|string',
            'resume'       => 'nullable|file|mimes:pdf,doc,docx|max:2048', // Fayl majburiy emas
            'status'       => 'in:pending,viewed,accepted,rejected',
        ];
    }
}

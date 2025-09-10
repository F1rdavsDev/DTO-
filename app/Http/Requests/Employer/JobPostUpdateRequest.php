<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;

class JobPostUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:job_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary_from' => 'required|integer|min:0',
            'salary_to' => 'required|integer|gte:salary_from',
            'salary_currency' => 'required|string|size:3',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:full_time,part_time,remote,contract',
            'is_active' => 'boolean',
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class JobPostStoreRequest extends FormRequest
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
            'salary_from' => 'required|numeric',
            'salary_to' => 'required|numeric|gte:salary_from',
            'salary_currency' => 'required|in:UZS,USD,EUR',
            'location' => 'required|string',
            'job_type' => 'required|in:full_time,part_time,remote',

            'title' => 'required|array',
            'title.*' => 'required|string',
            'description' => 'required|array',
            'description.*' => 'required|string',
            'slug' => 'required|array',
            'slug.*' => 'required|string',
        ];
    }
    
}

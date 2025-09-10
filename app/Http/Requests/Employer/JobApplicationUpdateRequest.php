<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;

class JobApplicationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'job_post_id' => 'required|exists:job_posts,id',
            'cover_letter' => 'nullable|string',
            'resume' => 'required|file',
            'status' => 'in:pending,viewed,accepted,rejected',
        ];
    }
}

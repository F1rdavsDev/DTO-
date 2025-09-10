<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class SavedJobUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_post_id' => 'required|exists:job_posts,id',
        ];
    }
}

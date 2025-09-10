<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\JobPost;
use App\Models\Category;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobPostFactory extends Factory
{
    protected $model = JobPost::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'category_id' => JobCategory::factory(),
            'salary_from' => 12500000,
            'salary_to' => 15000000,
            'salary_currency' => 'UZS',
            'job_type' => 'full_time',
            'location' => 'Tashkent',
            'is_active' => true,
        ];
    }
}

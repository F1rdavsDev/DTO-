<?php

namespace Database\Factories;

use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobCategory>
 */
class JobCategoryFactory extends Factory
{
    protected $model = JobCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
// JobCategoryFactory.php
public function definition()
{
    return [
        'name' => [
            'en' => $this->faker->word(),
            'uz' => $this->faker->word(),
        ],
        'slug' => [
            'en' => $this->faker->slug(),
            'uz' => $this->faker->slug(),
        ],
    ];
}

}

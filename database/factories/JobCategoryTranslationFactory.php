<?php

namespace Database\Factories;
    
use Illuminate\Database\Eloquent\Factories\Factory;

class JobCategoryTranslationFactory extends Factory
{
    protected $model = \App\Models\JobCategoryTranslation::class;

    public function definition(): array
    {
        return [
            'locale' => 'en',
            'name' => $this->faker->word(),
            'slug' => $this->faker->slug(),
        ];
    }
}

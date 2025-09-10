<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobPost;
use App\Models\JobApplication;
use App\Models\SavedJob;
use App\Models\Translation;
use App\Models\Language;
use App\Models\CurrencyRate;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tillar (unique)
        Language::factory()->createMany([
            ['name' => 'O‘zbek', 'prefix' => 'uz', 'is_active' => true],
            ['name' => 'Русский', 'prefix' => 'ru', 'is_active' => true],
            ['name' => 'English', 'prefix' => 'en', 'is_active' => true],
        ]);

        // Foydalanuvchilar
        $users = User::factory(10)->create();

        // Kategoriyalar
        $categories = JobCategory::factory(5)->create();

        // Kompaniyalar (har biri random userga tegishli)
        $companies = Company::factory(5)->make()->each(function ($company) use ($users) {
            $company->user_id = $users->random()->id;
            $company->save();
        });

        // Ish e'lonlari (har biri random kompaniya va kategoriya bilan)
        $jobPosts = JobPost::factory(20)->make()->each(function ($job) use ($companies, $categories) {
            $job->company_id = $companies->random()->id;
            $job->category_id = $categories->random()->id;
            $job->save();
        });

        // Arizalar (random user va job post)
        JobApplication::factory(10)->make()->each(function ($app) use ($users, $jobPosts) {
            $app->user_id = $users->random()->id;
            $app->job_post_id = $jobPosts->random()->id;
            $app->save();
        });

        // Wishlist (SavedJob) (random user va job post)
        SavedJob::factory(10)->make()->each(function ($saved) use ($users, $jobPosts) {
            $saved->user_id = $users->random()->id;
            $saved->job_post_id = $jobPosts->random()->id;
            $saved->save();
        });

        // Tarjimalar
        Translation::factory(10)->create();

        // Valyuta kurslari (unique)
        CurrencyRate::factory()->createMany([
            ['currency' => 'USD', 'rate' => 12500, 'rate_date' => now()],
            ['currency' => 'EUR', 'rate' => 13500, 'rate_date' => now()],
        ]);
    }
}

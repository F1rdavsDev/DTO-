<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\JobCategory;
use App\Observers\JobCategoryObserver;
use App\Models\JobApplication;
use App\Observers\JobApplicationObserver;
use App\Models\JobPost;
use App\Observers\JobPostObserver;
use App\Models\Company;
use App\Observers\CompanyObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(RepositoryServiceProvider::class);
    }
    public function boot(): void
    {
        JobCategory::observe(JobCategoryObserver::class);
        JobApplication::observe(JobApplicationObserver::class);
        JobPost::observe(JobPostObserver::class);
        Company::observe(CompanyObserver::class);
    }
}

<?php

namespace App\Observers;

use App\Models\JobCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class JobCategoryObserver
{
    public function saving(JobCategory $category)
    {
        $languages = DB::table('languages')->pluck('code');
        foreach ($languages as $locale) {
            if ($category->isDirty("name->{$locale}")) {
                $baseSlug = Str::slug($category->getTranslation('name', $locale));
                $slug = $baseSlug;
                $count = 1;
    
                while (JobCategory::where("slug->{$locale}", $slug)
                                  ->where('id', '!=', $category->id)->exists()) {
                    $slug = $baseSlug . '-' . $count++;
                }
    
                $category->setTranslation('slug', $locale, $slug);
            }
        }
    }

    public function created(JobCategory $category): void
    {
        $this->clearJobCategoryCache();
    }

    public function updated(JobCategory $category): void
    {
        $this->clearJobCategoryCache();
    }

    public function deleted(JobCategory $category): void
    {
        $this->clearJobCategoryCache();
    }

    private function clearJobCategoryCache(): void
    {
        Cache::forget('admin_job_categories_*');
        Cache::forget('public_categories_*');
    }
}
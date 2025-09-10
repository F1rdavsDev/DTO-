<?php

namespace App\Observers;

use App\Models\JobPost;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class JobPostObserver
{
    public function saving(JobPost $jobPost): void
    {
        foreach (array_keys($jobPost->getTranslationsArray()) as $locale) {
            if ($jobPost->isDirty("title:$locale")) {
                $baseSlug = Str::slug($jobPost->getTranslation('title', $locale));
                $slug = $baseSlug;
                $count = 1;
    
                while (JobPost::where("slug->{$locale}", $slug)
                             ->where('id', '!=', $jobPost->id)->exists()) {
                    $slug = $baseSlug . '-' . $count++;
                }
    
                $jobPost->setTranslation('slug', $locale, $slug);
            }
        }
    }

    public function created(JobPost $jobPost): void
    {
        $this->clearJobPostCache();
    }

    public function updated(JobPost $jobPost): void
    {
        $this->clearJobPostCache();
        Cache::forget("admin_job_post_{$jobPost->id}_*");
    }

    public function deleted(JobPost $jobPost): void
    {
        $this->clearJobPostCache();
        Cache::forget("admin_job_post_{$jobPost->id}_*");
    }

    private function clearJobPostCache(): void
    {
        Cache::forget('admin_job_posts_*');
        Cache::forget('public_jobs_*');
    }
}

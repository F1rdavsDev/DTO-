<?php

namespace App\Repositories;

use App\Models\JobPost;
use App\DTOs\JobPostDTO;
use App\DTOs\JobPostFilterDTO;
use App\Repositories\Interfaces\JobPostRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class JobPostRepository implements JobPostRepositoryInterface
{
    public function findById(int $id): ?JobPost
    {
        return JobPost::with(['company', 'category', 'translations'])->find($id);
    }

    public function findBySlug(string $slug, string $locale = 'en'): ?JobPost
    {
        return JobPost::where("slug->{$locale}", $slug)
            ->with(['company', 'category', 'translations'])
            ->first();
    }

    public function create(JobPostDTO $jobPostDTO): JobPost
    {
        $data = $jobPostDTO->toArray();
        $translations = $data['translations'] ?? [];
        unset($data['translations']);

        $jobPost = JobPost::create($data);

        if (!empty($translations)) {
            foreach ($translations as $locale => $translation) {
                $jobPost->translateOrNew($locale)->fill($translation);
            }
            $jobPost->save();
        }

        return $jobPost->load(['company', 'category', 'translations']);
    }

    public function update(int $id, JobPostDTO $jobPostDTO): ?JobPost
    {
        $jobPost = $this->findById($id);
        
        if (!$jobPost) {
            return null;
        }

        $data = $jobPostDTO->toArray();
        $translations = $data['translations'] ?? [];
        unset($data['translations']);

        $jobPost->update($data);

        if (!empty($translations)) {
            foreach ($translations as $locale => $translation) {
                $jobPost->translateOrNew($locale)->fill($translation);
            }
            $jobPost->save();
        }

        return $jobPost->fresh(['company', 'category', 'translations']);
    }

    public function delete(int $id): bool
    {
        $jobPost = $this->findById($id);
        
        if (!$jobPost) {
            return false;
        }

        return $jobPost->delete();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return JobPost::with(['company', 'category', 'translations'])
            ->paginate($perPage);
    }

    public function filter(JobPostFilterDTO $filterDTO): LengthAwarePaginator
    {
        $cacheKey = 'job_posts_filter_' . md5(json_encode($filterDTO->toArray()));
        
        return Cache::remember($cacheKey, 300, function () use ($filterDTO) {
            $query = JobPost::query()
                ->with(['company:id,name', 'category:id,name', 'translations']);

            if ($filterDTO->is_active !== null) {
                $query->where('is_active', $filterDTO->is_active);
            }

            if ($filterDTO->title) {
                $query->where('title', 'like', '%' . $filterDTO->title . '%');
            }

            if ($filterDTO->location) {
                $query->where('location', 'like', '%' . $filterDTO->location . '%');
            }

            if ($filterDTO->category) {
                $query->whereHas('category', function ($q) use ($filterDTO) {
                    $q->where('slug', $filterDTO->category)
                      ->orWhere('id', $filterDTO->category);
                });
            }

            if ($filterDTO->salary_from) {
                $query->where('salary_from', '>=', $filterDTO->salary_from);
            }

            if ($filterDTO->salary_to) {
                $query->where('salary_to', '<=', $filterDTO->salary_to);
            }

            if ($filterDTO->job_type) {
                $query->where('job_type', $filterDTO->job_type);
            }

            return $query->paginate($filterDTO->per_page);
        });
    }

    public function findByCompanyId(int $companyId): \Illuminate\Database\Eloquent\Collection
    {
        return JobPost::where('company_id', $companyId)
            ->with(['company', 'category', 'translations'])
            ->get();
    }

    public function findByCategoryId(int $categoryId): \Illuminate\Database\Eloquent\Collection
    {
        return JobPost::where('category_id', $categoryId)
            ->with(['company', 'category', 'translations'])
            ->get();
    }

    public function getActiveJobs(): \Illuminate\Database\Eloquent\Collection
    {
        return JobPost::where('is_active', true)
            ->with(['company', 'category', 'translations'])
            ->get();
    }
}

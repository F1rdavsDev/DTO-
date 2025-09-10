<?php

namespace App\Services;

use App\Models\JobPost;
use App\DTOs\JobPostDTO;
use App\DTOs\JobPostFilterDTO;
use App\Repositories\Interfaces\JobPostRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class JobPostService
{
    public function __construct(
        private JobPostRepositoryInterface $jobPostRepository
    ) {}

    public function findById(int $id): ?JobPost
    {
        return $this->jobPostRepository->findById($id);
    }

    public function findBySlug(string $slug, string $locale = 'en'): ?JobPost
    {
        return $this->jobPostRepository->findBySlug($slug, $locale);
    }

    public function create(array $data): JobPost
    {
        $jobPostDTO = JobPostDTO::fromArray($data);
        return $this->jobPostRepository->create($jobPostDTO);
    }

    public function update(int $id, array $data): ?JobPost
    {
        $jobPostDTO = JobPostDTO::fromArray($data);
        return $this->jobPostRepository->update($id, $jobPostDTO);
    }

    public function delete(int $id): bool
    {
        return $this->jobPostRepository->delete($id);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobPostRepository->paginate($perPage);
    }

    public function filter(array $filters): LengthAwarePaginator
    {
        $filterDTO = JobPostFilterDTO::fromRequest($filters);
        return $this->jobPostRepository->filter($filterDTO);
    }

    public function findByCompanyId(int $companyId): Collection
    {
        return $this->jobPostRepository->findByCompanyId($companyId);
    }

    public function findByCategoryId(int $categoryId): Collection
    {
        return $this->jobPostRepository->findByCategoryId($categoryId);
    }

    public function getActiveJobs(): Collection
    {
        return $this->jobPostRepository->getActiveJobs();
    }

    public function getPublicJobs(array $filters = []): LengthAwarePaginator
    {
        $filters['is_active'] = true;
        return $this->filter($filters);
    }

    public function toggleStatus(int $id): ?JobPost
    {
        $jobPost = $this->findById($id);
        
        if (!$jobPost) {
            return null;
        }

        $jobPost->update(['is_active' => !$jobPost->is_active]);
        
        // Cache'ni tozalash
        Cache::forget('job_posts_filter_*');
        
        return $jobPost->fresh();
    }

    public function getJobPostWithDetails(int $id): ?JobPost
    {
        return JobPost::with([
            'company.user',
            'category.translations',
            'translations',
            'applications.user'
        ])->find($id);
    }

    public function searchJobs(string $query, array $filters = []): LengthAwarePaginator
    {
        $filters['title'] = $query;
        return $this->filter($filters);
    }
}

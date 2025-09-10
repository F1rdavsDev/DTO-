<?php

namespace App\Repositories\Interfaces;

use App\Models\JobPost;
use App\DTOs\JobPostDTO;
use App\DTOs\JobPostFilterDTO;
use Illuminate\Pagination\LengthAwarePaginator;

interface JobPostRepositoryInterface
{
    public function findById(int $id): ?JobPost;
    public function findBySlug(string $slug, string $locale = 'en'): ?JobPost;
    public function create(JobPostDTO $jobPostDTO): JobPost;
    public function update(int $id, JobPostDTO $jobPostDTO): ?JobPost;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function filter(JobPostFilterDTO $filterDTO): LengthAwarePaginator;
    public function findByCompanyId(int $companyId): \Illuminate\Database\Eloquent\Collection;
    public function findByCategoryId(int $categoryId): \Illuminate\Database\Eloquent\Collection;
    public function getActiveJobs(): \Illuminate\Database\Eloquent\Collection;
}

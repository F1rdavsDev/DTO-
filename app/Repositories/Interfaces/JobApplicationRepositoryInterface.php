<?php

namespace App\Repositories\Interfaces;

use App\Models\JobApplication;
use App\DTOs\JobApplicationDTO;
use Illuminate\Pagination\LengthAwarePaginator;

interface JobApplicationRepositoryInterface
{
    public function findById(int $id): ?JobApplication;
    public function create(JobApplicationDTO $jobApplicationDTO): JobApplication;
    public function update(int $id, JobApplicationDTO $jobApplicationDTO): ?JobApplication;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function findByUserId(int $userId): \Illuminate\Database\Eloquent\Collection;
    public function findByJobPostId(int $jobPostId): \Illuminate\Database\Eloquent\Collection;
    public function findByStatus(string $status): \Illuminate\Database\Eloquent\Collection;
    public function findByUserAndJobPost(int $userId, int $jobPostId): ?JobApplication;
}

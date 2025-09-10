<?php

namespace App\Repositories;

use App\Models\JobApplication;
use App\DTOs\JobApplicationDTO;
use App\Repositories\Interfaces\JobApplicationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class JobApplicationRepository implements JobApplicationRepositoryInterface
{
    public function findById(int $id): ?JobApplication
    {
        return JobApplication::with(['user', 'jobPost'])->find($id);
    }

    public function create(JobApplicationDTO $jobApplicationDTO): JobApplication
    {
        return JobApplication::create($jobApplicationDTO->toArray());
    }

    public function update(int $id, JobApplicationDTO $jobApplicationDTO): ?JobApplication
    {
        $application = $this->findById($id);
        
        if (!$application) {
            return null;
        }

        $application->update($jobApplicationDTO->toArray());
        return $application->fresh(['user', 'jobPost']);
    }

    public function delete(int $id): bool
    {
        $application = $this->findById($id);
        
        if (!$application) {
            return false;
        }

        return $application->delete();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return JobApplication::with(['user', 'jobPost'])
            ->latest()
            ->paginate($perPage);
    }

    public function findByUserId(int $userId): \Illuminate\Database\Eloquent\Collection
    {
        return JobApplication::where('user_id', $userId)
            ->with(['user', 'jobPost'])
            ->latest()
            ->get();
    }

    public function findByJobPostId(int $jobPostId): \Illuminate\Database\Eloquent\Collection
    {
        return JobApplication::where('job_post_id', $jobPostId)
            ->with(['user', 'jobPost'])
            ->latest()
            ->get();
    }

    public function findByStatus(string $status): \Illuminate\Database\Eloquent\Collection
    {
        return JobApplication::where('status', $status)
            ->with(['user', 'jobPost'])
            ->latest()
            ->get();
    }

    public function findByUserAndJobPost(int $userId, int $jobPostId): ?JobApplication
    {
        return JobApplication::where('user_id', $userId)
            ->where('job_post_id', $jobPostId)
            ->with(['user', 'jobPost'])
            ->first();
    }
}

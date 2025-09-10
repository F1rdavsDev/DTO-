<?php

namespace App\Services;

use App\Models\JobApplication;
use App\DTOs\JobApplicationDTO;
use App\Repositories\Interfaces\JobApplicationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class JobApplicationService
{
    public function __construct(
        private JobApplicationRepositoryInterface $jobApplicationRepository
    ) {}

    public function findById(int $id): ?JobApplication
    {
        return $this->jobApplicationRepository->findById($id);
    }

    public function create(array $data): JobApplication
    {
        $jobApplicationDTO = JobApplicationDTO::fromArray($data);
        return $this->jobApplicationRepository->create($jobApplicationDTO);
    }

    public function update(int $id, array $data): ?JobApplication
    {
        $jobApplicationDTO = JobApplicationDTO::fromArray($data);
        return $this->jobApplicationRepository->update($id, $jobApplicationDTO);
    }

    public function delete(int $id): bool
    {
        return $this->jobApplicationRepository->delete($id);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobApplicationRepository->paginate($perPage);
    }

    public function findByUserId(int $userId): Collection
    {
        return $this->jobApplicationRepository->findByUserId($userId);
    }

    public function findByJobPostId(int $jobPostId): Collection
    {
        return $this->jobApplicationRepository->findByJobPostId($jobPostId);
    }

    public function findByStatus(string $status): Collection
    {
        return $this->jobApplicationRepository->findByStatus($status);
    }

    public function findByUserAndJobPost(int $userId, int $jobPostId): ?JobApplication
    {
        return $this->jobApplicationRepository->findByUserAndJobPost($userId, $jobPostId);
    }

    public function applyForJob(int $userId, int $jobPostId, array $data): JobApplication
    {
        // Avval ariza mavjudligini tekshirish
        $existingApplication = $this->findByUserAndJobPost($userId, $jobPostId);
        
        if ($existingApplication) {
            throw new \Exception('You have already applied for this job.');
        }

        $applicationData = array_merge($data, [
            'user_id' => $userId,
            'job_post_id' => $jobPostId,
            'status' => 'pending'
        ]);

        return $this->create($applicationData);
    }

    public function updateApplicationStatus(int $id, string $status): ?JobApplication
    {
        $allowedStatuses = ['pending', 'accepted', 'rejected', 'interviewed'];
        
        if (!in_array($status, $allowedStatuses)) {
            throw new \Exception('Invalid status provided.');
        }

        return $this->update($id, ['status' => $status]);
    }

    public function uploadResume($file): string
    {
        if (!$file || !$file->isValid()) {
            throw new \Exception('Invalid file provided.');
        }

        $allowedMimes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Only PDF and Word documents are allowed.');
        }

        return $file->store('resumes', 'public');
    }

    public function deleteResume(string $resumePath): bool
    {
        if (Storage::disk('public')->exists($resumePath)) {
            return Storage::disk('public')->delete($resumePath);
        }
        
        return false;
    }

    public function getUserApplications(int $userId, array $filters = []): LengthAwarePaginator
    {
        $query = JobApplication::where('user_id', $userId)
            ->with(['jobPost.company', 'jobPost.translations']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['per_page'])) {
            $perPage = $filters['per_page'];
        } else {
            $perPage = 15;
        }

        return $query->latest()->paginate($perPage);
    }

    public function getJobApplications(int $jobPostId, array $filters = []): LengthAwarePaginator
    {
        $query = JobApplication::where('job_post_id', $jobPostId)
            ->with(['user', 'jobPost']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['per_page'])) {
            $perPage = $filters['per_page'];
        } else {
            $perPage = 15;
        }

        return $query->latest()->paginate($perPage);
    }
}

<?php

namespace App\Http\Controllers\Api\V1\User\Employer;

use App\Http\Controllers\Controller;
use App\Services\JobPostService;
use App\Services\CompanyService;
use Illuminate\Http\Request;
use App\Http\Resources\JobPostResource;
use App\Http\Requests\Employer\JobPostStoreRequest;
use App\Http\Requests\Employer\JobPostUpdateRequest;

class JobPostController extends Controller
{
    public function __construct(
        private JobPostService $jobPostService,
        private CompanyService $companyService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $company = $this->companyService->findByUserId($user->id);
        
        if (!$company) {
            return $this->error('Company not found', 404);
        }

        $jobs = $this->jobPostService->findByCompanyId($company->id);
        return $this->success(JobPostResource::collection($jobs));
    }

    public function store(JobPostStoreRequest $request)
    {
        try {
            $user = $request->user();
            $company = $this->companyService->findByUserId($user->id);
            
            if (!$company) {
                return $this->error('Company not found', 404);
            }

            $data = $request->except(['title', 'description']);
            $data['company_id'] = $company->id;
            
            // Translation ma'lumotlarini tayyorlash
            $translations = [];
            foreach (['uz', 'en', 'ru'] as $locale) {
                if ($request->has("title.$locale") && $request->has("description.$locale")) {
                    $translations[$locale] = [
                        'title' => $request->input("title.$locale"),
                        'description' => $request->input("description.$locale"),
                        'slug' => \Str::slug($request->input("title.$locale"))
                    ];
                }
            }
            $data['translations'] = $translations;

            $jobPost = $this->jobPostService->create($data);

            return $this->success(new JobPostResource($jobPost), __('Job Post messages.created'), 201);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function show(int $id)
    {
        $jobPost = $this->jobPostService->getJobPostWithDetails($id);
        
        if (!$jobPost) {
            return $this->error('Job post not found', 404);
        }

        return $this->success(new JobPostResource($jobPost));
    }

    public function update(JobPostUpdateRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            
            // Translation ma'lumotlarini tayyorlash
            $translations = [];
            foreach (['uz', 'en', 'ru'] as $locale) {
                if ($request->has("title.$locale") && $request->has("description.$locale")) {
                    $translations[$locale] = [
                        'title' => $request->input("title.$locale"),
                        'description' => $request->input("description.$locale"),
                        'slug' => \Str::slug($request->input("title.$locale"))
                    ];
                }
            }
            $data['translations'] = $translations;

            $jobPost = $this->jobPostService->update($id, $data);
            
            if (!$jobPost) {
                return $this->error('Job post not found', 404);
            }

            return $this->success(new JobPostResource($jobPost), __('Job Post messages.updated'));
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function destroy(int $id)
    {
        $jobPost = $this->jobPostService->findById($id);
        
        if (!$jobPost) {
            return $this->error('Job post not found', 404);
        }

        $this->jobPostService->delete($id);
        return $this->success([], __('Job Post messages.deleted'));
    }

    public function toggleStatus(int $id)
    {
        $jobPost = $this->jobPostService->toggleStatus($id);
        
        if (!$jobPost) {
            return $this->error('Job post not found', 404);
        }

        return $this->success(new JobPostResource($jobPost), 'Status updated successfully');
    }
}


<?php

namespace App\Http\Controllers\Api\V1\User\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobPostResource;
use App\Services\JobPostService;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function __construct(
        private JobPostService $jobPostService
    ) {}

    public function index(Request $request)
    {
        $jobs = $this->jobPostService->getPublicJobs($request->all());

        return $this->responsePagination(
            $jobs,
            JobPostResource::collection($jobs)->items()
        );
    }

    public function show(int $id)
    {
        $job = $this->jobPostService->getJobPostWithDetails($id);
        
        if (!$job) {
            return $this->error('Job post not found', 404);
        }

        return $this->success(
            new JobPostResource($job)
        );
    }

    public function showBySlug($slug)
    {
        $job = $this->jobPostService->findBySlug($slug, app()->getLocale());
        
        if (!$job) {
            return $this->error('Job post not found', 404);
        }

        return response()->json([
            'id' => $job->id,
            'title' => $job->getTranslation('title', app()->getLocale()),
            'slug' => $slug,
            'description' => $job->getTranslation('description', app()->getLocale()),
            'company_id' => $job->company_id,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Api\V1\User\User;

use App\Http\Controllers\Controller;
use App\Services\JobApplicationService;
use App\Http\Resources\JobApplicationResource;
use Illuminate\Http\Request;
use App\Http\Requests\User\JobApplicationStoreRequest;

class JobApplicationController extends Controller
{
    public function __construct(
        private JobApplicationService $jobApplicationService
    ) {}

    public function index(Request $request)
    {
        $applications = $this->jobApplicationService->getUserApplications(
            $request->user()->id,
            $request->all()
        );
        
        return $this->success(
            JobApplicationResource::collection($applications->items())
        );
    }

    public function store(JobApplicationStoreRequest $request, $job_post_id)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('resume')) {
                $data['resume'] = $this->jobApplicationService->uploadResume($request->file('resume'));
            }

            $application = $this->jobApplicationService->applyForJob(
                $request->user()->id,
                $job_post_id,
                $data
            );

            return $this->success(
                new JobApplicationResource($application),
                __('messages.created'),
                201
            );
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function show(int $id)
    {
        $application = $this->jobApplicationService->findById($id);
        
        if (!$application) {
            return $this->error('Application not found', 404);
        }

        return $this->success(
            new JobApplicationResource($application),
            __('messages.success')
        );
    }

    public function destroy(int $id)
    {
        $application = $this->jobApplicationService->findById($id);
        
        if (!$application) {
            return $this->error('Application not found', 404);
        }

        // Resume faylini o'chirish
        if ($application->resume) {
            $this->jobApplicationService->deleteResume($application->resume);
        }

        $this->jobApplicationService->delete($id);
        
        return $this->success([], __('messages.deleted'));
    }
}


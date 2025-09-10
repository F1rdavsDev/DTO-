<?php

namespace App\Http\Controllers\Api\V1\User\Employer;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use App\Http\Resources\JobApplicationResource;
use App\Http\Requests\Employer\JobApplicationStoreRequest;
use App\Http\Requests\Employer\JobApplicationUpdateRequest;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {

        $perPage = $request->query('per_page', 20);
        $items = JobApplication::whereHas('jobPost.company', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->latest()->paginate($perPage);

        return $this->responsePagination($items, JobApplicationResource::collection($items));
    }

    public function store(JobApplicationStoreRequest $request)
    {
        return $this->error(__('messages.forbidden'), 403);
    }

    public function show(JobApplication $jobapplication)
    {
        $this->authorize('view', $jobapplication);
        return $this->success(new JobApplicationResource($jobapplication));
    }

    public function update(JobApplicationUpdateRequest $request, JobApplication $jobapplication)
    {
        $this->authorize('update', $jobapplication);
        $jobapplication->fill($request->validated())->save();
        return $this->success(new JobApplicationResource($jobapplication), __('Job Application messages.updated'));
    }

    public function destroy(JobApplication $jobapplication)
    {
        $this->authorize('delete', $jobapplication);
        $jobapplication->delete();
        return $this->success([], __('Job Application messages.deleted'));
    }
}


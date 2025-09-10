<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use App\Http\Resources\JobApplicationResource;
use App\Http\Requests\Admin\JobApplicationStoreRequest;
use App\Http\Requests\Admin\JobApplicationUpdateRequest;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $query = JobApplication::query();

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $items = $query->latest()->paginate($perPage);
        return $this->responsePagination($items, JobApplicationResource::collection($items)->items());
    }

    public function store(JobApplicationStoreRequest $request)
    {
        $item = JobApplication::create($request->validated());
        return $this->success(new JobApplicationResource($item), __('Job Application messages.created'), 201);
    }

    public function show(JobApplication $jobapplication)
    {
        return $this->success(new JobApplicationResource($jobapplication));
    }

    public function update(JobApplicationUpdateRequest $request, JobApplication $jobapplication)
    {
        $jobapplication->fill($request->validated())->save();
        return $this->success(new JobApplicationResource($jobapplication), __('Job Application messages.updated'));
    }

    public function destroy(JobApplication $jobapplication)
    {
        $jobapplication->delete();
        return $this->success([], __('Job Application messages.deleted'));
    }
}


<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobPost;
use App\Http\Resources\JobPostResource;
use App\Http\Requests\Admin\JobPostStoreRequest;
use App\Http\Requests\Admin\JobPostUpdateRequest;
use Illuminate\Support\Facades\Cache;

class JobPostController extends Controller
{
   public function index(Request $request)
{
    $perPage  = $request->query('per_page', 20);
    $search   = $request->query('search');
    $category = $request->query('category');
    $status   = $request->query('status');
    $locale   = $request->header('Accept-Language', 'uz');

    $query = JobPost::with(['company:id,name', 'category:id'])
        ->orderBy('created_at', 'desc');

    if ($search) {
        $query->where(function ($q) use ($search, $locale) {
            $q->where("title->{$locale}", 'like', "%{$search}%")
              ->orWhere("description->{$locale}", 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    if ($category) {
        $query->whereHas('category', function ($q) use ($category) {
            $q->where('id', $category)->orWhere('slug', $category);
        });
    }

    if (!is_null($status)) {
        $query->where('is_active', $status);
    }

    $items = $query->paginate($perPage);

    return $this->responsePagination($items, JobPostResource::collection($items));
}

    
    

    public function store(JobPostStoreRequest $request)
    {
        $item = JobPost::create($request->validated());
        
        return $this->success(new JobPostResource($item), __('Job Post messages.created'), 201);
    }

    public function show(JobPost $jobpost)
    {
        $locale = request()->header('Accept-Language', 'uz');
        $cacheKey = "admin_job_post_{$jobpost->id}_{$locale}";
        
        $item = Cache::rememberForever($cacheKey, function () use ($jobpost) {
            return $jobpost->load(['company:id,name', 'category:id,name']);
        });
        
        return $this->success(new JobPostResource($item));
    }

    public function update(JobPostUpdateRequest $request, JobPost $jobpost)
    {
        $jobpost->fill($request->validated())->save();

        return $this->success(new JobPostResource($jobpost), __('Job Post messages.updated'));
    }

    public function destroy(JobPost $jobpost)
    {
        $jobpost->delete();

        return $this->success([], __('Job Post messages.deleted'));
    }
}

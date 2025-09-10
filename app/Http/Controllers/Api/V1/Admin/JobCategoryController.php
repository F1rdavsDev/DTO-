<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Models\Language;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\JobPostResource;
use App\Http\Resources\JobCategoryResource;
use App\Http\Requests\Admin\JobCategoryStoreRequest;

class JobCategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $items = JobCategory::with(['translations'])->paginate($perPage);
        return $this->responsePagination($items, JobCategoryResource::collection($items));
    }

    public function store(JobCategoryStoreRequest $request)
    {
        $item = JobCategory::create([
            'is_active' => $request->is_active,
        ]);
        $translations = $this->prepareTranslations($request->translations, ['name', 'slug']);
        $item->fill($translations);
        $item->save();

        $this->clearCategoryCache();

        return $this->success(new JobCategoryResource($item), __('Job Category messages.created'), 201);
    }
    public function show(JobCategory $jobCategory)
    {
        return $this->success(new JobCategoryResource($jobCategory->load('translations')));
    }

    public function update(JobCategoryStoreRequest $request, JobCategory $jobCategory)
    {
        $jobCategory->update([
            'is_active' => $request->is_active,
        ]);

        $translations = $this->prepareTranslations($request->translations, ['name', 'slug']);
        $jobCategory->fill($translations);
        $jobCategory->save();

        $this->clearCategoryCache();

        return $this->success(new JobCategoryResource($jobCategory->fresh()), __('Job Category messages.updated'));
    }
    public function destroy(JobCategory $jobCategory)
    {
        $jobCategory->delete();
        return $this->success([], __('Job Category messages.deleted'));
    }

    private function clearCategoryCache()
    {
        Cache::forget('admin_categories_*');
        Cache::forget('public_categories_*');
    }
}

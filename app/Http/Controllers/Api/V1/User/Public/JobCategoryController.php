<?php

namespace App\Http\Controllers\Api\V1\User\Public;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use App\Http\Resources\JobCategoryResource;
use Illuminate\Support\Facades\Cache;

class JobCategoryController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->header('Accept-Language', 'uz');
        
        $cacheKey = "public_categories_{$locale}";
        
        $categories = Cache::rememberForever($cacheKey, function () use ($locale) {
            return JobCategory::where('is_active', true)->get();
        });
        
        return $this->success(
            JobCategoryResource::collection($categories)
        );
    }
}

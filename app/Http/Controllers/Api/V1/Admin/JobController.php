<?php

namespace App\Http\Controllers\Api\V1\PlatformaGlobalAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobPost;
use App\Http\Resources\JobPostResource;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = JobPost::all();
        return $this->success(JobPostResource::collection($jobs), 'Job posts retrieved successfully');
    }
}

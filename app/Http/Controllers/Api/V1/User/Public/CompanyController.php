<?php

namespace App\Http\Controllers\Api\V1\User\Public;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Resources\CompanyResource;
use Illuminate\Support\Facades\Cache;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'public_companies_' . md5(json_encode($request->all()));
        $companies = Cache::rememberForever($cacheKey, function () {
            return Company::whereHas('jobPosts', function ($q) {
                $q->where('is_active', true);
            })->get();
        });

        return $this->success(
            CompanyResource::collection($companies)
        );
    }

    public function show(Company $company)
    {
        return $this->success(
            new CompanyResource($company)
        );
    }
}

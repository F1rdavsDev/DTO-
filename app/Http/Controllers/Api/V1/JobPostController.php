<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\JobPost;
use App\Models\CurrencyRate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\JobPostResource;

class JobPostController extends Controller
{
    public function index(Request $request)
    {
        $jobs = JobPost::query()->with('company', 'category')->get();
        $targetCurrency = $request->input('currency', 'USD');
        $rate = CurrencyRate::where('currency', $targetCurrency)->orderByDesc('rate_date')->first();
    
        $jobs = $jobs->map(function ($job) use ($rate, $targetCurrency) {
            if ($job->salary_currency === 'UZS' && $targetCurrency !== 'UZS' && $rate) {
                $job->salary_from_converted = round($job->salary_from / $rate->rate, 2);
                $job->salary_to_converted = round($job->salary_to / $rate->rate, 2);
                $job->salary_currency_converted = $targetCurrency;
            }
            return $job;
        });
    
        return $this->success($jobs);
    }

    public function show(JobPost $jobpost)
    {
        return $this->success(new JobPostResource($jobpost->load(['company:id,name', 'category:id,name'])));
    }
}
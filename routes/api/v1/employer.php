<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\Employer\CompanyController;
use App\Http\Controllers\Api\V1\User\Employer\JobPostController;
use App\Http\Controllers\Api\V1\User\Employer\JobApplicationController;

Route::middleware(['auth:sanctum', 'verified', 'role:employer'])->prefix('employer')->group(function () {
    Route::apiResource('company', CompanyController::class)->only(['show', 'store', 'update']);
    Route::apiResource('jobs', JobPostController::class);
    Route::get('jobs/{job}/applications', [JobApplicationController::class, 'index']);
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\Public\CompanyController;
use App\Http\Controllers\Api\V1\User\Public\JobCategoryController;
use App\Http\Controllers\Api\V1\User\Public\JobPostController;

Route::get('/jobs', [JobPostController::class, 'index']); // list with filters
Route::get('/jobs/{slug}', [JobPostController::class, 'show']);

Route::get('/categories', [JobCategoryController::class, 'index']);
Route::get('/companies', [CompanyController::class, 'index']);
Route::prefix('v1/public')->group(function () {
    Route::get('/jobs/{slug}', [JobPostController::class, 'showBySlug']);
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\User\ProfileController;
use App\Http\Controllers\Api\V1\User\User\SavedJobController;
use App\Http\Controllers\Api\V1\User\User\JobApplicationController;

Route::middleware(['auth:sanctum', 'verified', 'role:user'])->group(function () {
    Route::get('/user/profile', [ProfileController::class, 'show']);
    Route::put('/user/profile', [ProfileController::class, 'update']);

    Route::get('/user/saved-jobs', [SavedJobController::class, 'index']);
    Route::post('/user/saved-jobs/{job_post_id}', [SavedJobController::class, 'store']);
    Route::delete('/user/saved-jobs/{job_post_id}', [SavedJobController::class, 'destroy']);

    Route::get('/user/applications', [JobApplicationController::class, 'index']);
    Route::post('/jobs/{job_post_id}/apply', [JobApplicationController::class, 'store']);
});

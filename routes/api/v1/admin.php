<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\{
    UserController,
    CompanyController,
    JobCategoryController,
    TranslationController,
    LanguageController,
    CurrencyRateController,
    JobPostController,
    JobApplicationController
};

Route::middleware(['auth:sanctum', 'verified', 'role:admin', 'setlocale'])
    ->prefix('admin')
    ->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('companies', CompanyController::class);
        Route::apiResource('job-categories', JobCategoryController::class);
        Route::apiResource('languages', LanguageController::class);
        Route::apiResource('translations', TranslationController::class);
        Route::apiResource('job-applications', JobApplicationController::class);
        Route::apiResource('currency-rates', CurrencyRateController::class);
        Route::apiResource('job-posts', JobPostController::class);
    });

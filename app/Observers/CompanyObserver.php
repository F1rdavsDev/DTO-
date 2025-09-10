<?php

namespace App\Observers;

use App\Models\Company;
use Illuminate\Support\Facades\Cache;

class CompanyObserver
{
    public function created(Company $company): void
    {
        $this->clearCompanyCache();
    }

    public function updated(Company $company): void
    {
        $this->clearCompanyCache();
    }

    public function deleted(Company $company): void
    {
        $this->clearCompanyCache();
    }

    private function clearCompanyCache(): void
    {
        Cache::forget('admin_companies_*');
        Cache::forget('public_companies_*');
    }
} 
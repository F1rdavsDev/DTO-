<?php

namespace App\Http\Controllers\Api\V1\User\Employer;

use App\Http\Controllers\Controller;
use App\Services\CompanyService;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;
use App\Http\Requests\Employer\CompanyStoreRequest;
use App\Http\Requests\Employer\CompanyUpdateRequest;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    public function index()
    {
        $companies = $this->companyService->paginate();
        return $this->success(CompanyResource::collection($companies->items()));
    }

    public function store(CompanyStoreRequest $request)
    {
        try {
            $data = $request->validated();
            
            if ($request->hasFile('logo')) {
                $data['logo'] = $this->uploadLogo($request->file('logo'));
            }
            
            $company = $this->companyService->createForUser($request->user()->id, $data);
            
            return $this->success(new CompanyResource($company), __('Company messages.created'), 201);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function show(int $id)
    {
        $company = $this->companyService->getCompanyWithJobs($id);
        
        if (!$company) {
            return $this->error('Company not found', 404);
        }

        return $this->success(new CompanyResource($company));
    }

    public function update(CompanyUpdateRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            
            if ($request->hasFile('logo')) {
                // Eski logoni o'chirish
                $company = $this->companyService->findById($id);
                if ($company && $company->logo) {
                    $this->deleteLogo($company->logo);
                }
                
                $data['logo'] = $this->uploadLogo($request->file('logo'));
            }
            
            $company = $this->companyService->update($id, $data);
            
            if (!$company) {
                return $this->error('Company not found', 404);
            }

            return $this->success(new CompanyResource($company), __('Company messages.updated'));
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function destroy(int $id)
    {
        $company = $this->companyService->findById($id);
        
        if (!$company) {
            return $this->error('Company not found', 404);
        }

        // Logoni o'chirish
        if ($company->logo) {
            $this->deleteLogo($company->logo);
        }

        $this->companyService->delete($id);
        return $this->success([], __('Company messages.deleted'));
    }

    public function myCompany(Request $request)
    {
        $company = $this->companyService->findByUserId($request->user()->id);
        
        if (!$company) {
            return $this->error('Company not found', 404);
        }

        return $this->success(new CompanyResource($company));
    }

    private function uploadLogo($file): string
    {
        if (!$file || !$file->isValid()) {
            throw new \Exception('Invalid file provided.');
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Only image files are allowed for logo.');
        }

        return $file->store('logos', 'public');
    }

    private function deleteLogo(string $logoPath): bool
    {
        if (Storage::disk('public')->exists($logoPath)) {
            return Storage::disk('public')->delete($logoPath);
        }
        
        return false;
    }
}


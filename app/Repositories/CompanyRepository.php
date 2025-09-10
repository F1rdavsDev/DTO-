<?php

namespace App\Repositories;

use App\Models\Company;
use App\DTOs\CompanyDTO;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function findById(int $id): ?Company
    {
        return Company::with(['user', 'jobPosts'])->find($id);
    }

    public function findByUserId(int $userId): ?Company
    {
        return Company::where('user_id', $userId)
            ->with(['user', 'jobPosts'])
            ->first();
    }

    public function create(CompanyDTO $companyDTO): Company
    {
        return Company::create($companyDTO->toArray());
    }

    public function update(int $id, CompanyDTO $companyDTO): ?Company
    {
        $company = $this->findById($id);
        
        if (!$company) {
            return null;
        }

        $company->update($companyDTO->toArray());
        return $company->fresh(['user', 'jobPosts']);
    }

    public function delete(int $id): bool
    {
        $company = $this->findById($id);
        
        if (!$company) {
            return false;
        }

        return $company->delete();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Company::with(['user', 'jobPosts'])
            ->paginate($perPage);
    }

    public function searchByName(string $name): \Illuminate\Database\Eloquent\Collection
    {
        return Company::where('name', 'like', '%' . $name . '%')
            ->with(['user', 'jobPosts'])
            ->get();
    }
}

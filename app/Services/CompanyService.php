<?php

namespace App\Services;

use App\Models\Company;
use App\DTOs\CompanyDTO;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CompanyService
{
    public function __construct(
        private CompanyRepositoryInterface $companyRepository
    ) {}

    public function findById(int $id): ?Company
    {
        return $this->companyRepository->findById($id);
    }

    public function findByUserId(int $userId): ?Company
    {
        return $this->companyRepository->findByUserId($userId);
    }

    public function create(array $data): Company
    {
        $companyDTO = CompanyDTO::fromArray($data);
        return $this->companyRepository->create($companyDTO);
    }

    public function update(int $id, array $data): ?Company
    {
        $companyDTO = CompanyDTO::fromArray($data);
        return $this->companyRepository->update($id, $companyDTO);
    }

    public function delete(int $id): bool
    {
        return $this->companyRepository->delete($id);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->companyRepository->paginate($perPage);
    }

    public function searchByName(string $name): Collection
    {
        return $this->companyRepository->searchByName($name);
    }

    public function createForUser(int $userId, array $companyData): Company
    {
        $companyData['user_id'] = $userId;
        return $this->create($companyData);
    }

    public function updateCompanyProfile(int $companyId, array $data): ?Company
    {
        // Faqat ruxsat etilgan maydonlarni yangilash
        $allowedFields = ['name', 'description', 'website', 'address'];
        $filteredData = array_intersect_key($data, array_flip($allowedFields));
        
        return $this->update($companyId, $filteredData);
    }

    public function getCompanyWithJobs(int $companyId): ?Company
    {
        return Company::with([
            'user',
            'jobPosts.translations',
            'jobPosts.category',
            'jobPosts.applications'
        ])->find($companyId);
    }
}

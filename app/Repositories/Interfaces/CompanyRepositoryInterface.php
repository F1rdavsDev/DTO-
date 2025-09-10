<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use App\DTOs\CompanyDTO;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyRepositoryInterface
{
    public function findById(int $id): ?Company;
    public function findByUserId(int $userId): ?Company;
    public function create(CompanyDTO $companyDTO): Company;
    public function update(int $id, CompanyDTO $companyDTO): ?Company;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function searchByName(string $name): \Illuminate\Database\Eloquent\Collection;
}

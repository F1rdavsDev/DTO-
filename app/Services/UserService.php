<?php

namespace App\Services;

use App\Models\User;
use App\DTOs\UserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function findById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    public function create(array $data): User
    {
        $userDTO = UserDTO::fromArray($data);
        return $this->userRepository->create($userDTO);
    }

    public function update(int $id, array $data): ?User
    {
        $userDTO = UserDTO::fromArray($data);
        return $this->userRepository->update($id, $userDTO);
    }

    public function delete(int $id): bool
    {
        return $this->userRepository->delete($id);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage);
    }

    public function findByRole(string $role): Collection
    {
        return $this->userRepository->findByRole($role);
    }

    public function createEmployer(array $userData, array $companyData): User
    {
        $userData['role'] = 'employer';
        $user = $this->create($userData);
        
        // Company yaratish uchun alohida service ishlatish kerak
        // Bu yerda CompanyService dependency injection qilish kerak
        return $user;
    }

    public function updateProfile(int $userId, array $data): ?User
    {
        // Faqat profile ma'lumotlarini yangilash
        $allowedFields = ['name', 'phone'];
        $filteredData = array_intersect_key($data, array_flip($allowedFields));
        
        return $this->update($userId, $filteredData);
    }
}

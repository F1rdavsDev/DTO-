<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use App\DTOs\UserDTO;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function create(UserDTO $userDTO): User;
    public function update(int $id, UserDTO $userDTO): ?User;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function findByRole(string $role): \Illuminate\Database\Eloquent\Collection;
}

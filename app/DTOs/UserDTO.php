<?php

namespace App\DTOs;

class UserDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $role = null,
        public ?string $password = null,
        public ?string $email_verified_at = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            role: $data['role'] ?? null,
            password: $data['password'] ?? null,
            email_verified_at: $data['email_verified_at'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'password' => $this->password,
            'email_verified_at' => $this->email_verified_at,
        ], fn($value) => $value !== null);
    }
}

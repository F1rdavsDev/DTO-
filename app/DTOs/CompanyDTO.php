<?php

namespace App\DTOs;

class CompanyDTO
{
    public function __construct(
        public ?int $id = null,
        public ?int $user_id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $website = null,
        public ?string $logo = null,
        public ?string $address = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            user_id: $data['user_id'] ?? null,
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            website: $data['website'] ?? null,
            logo: $data['logo'] ?? null,
            address: $data['address'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'description' => $this->description,
            'website' => $this->website,
            'logo' => $this->logo,
            'address' => $this->address,
        ], fn($value) => $value !== null);
    }
}

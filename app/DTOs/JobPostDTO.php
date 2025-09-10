<?php

namespace App\DTOs;

class JobPostDTO
{
    public function __construct(
        public ?int $id = null,
        public ?int $company_id = null,
        public ?int $category_id = null,
        public ?float $salary_from = null,
        public ?float $salary_to = null,
        public ?string $salary_currency = null,
        public ?string $location = null,
        public ?string $job_type = null,
        public ?bool $is_active = null,
        public ?array $translations = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            company_id: $data['company_id'] ?? null,
            category_id: $data['category_id'] ?? null,
            salary_from: $data['salary_from'] ?? null,
            salary_to: $data['salary_to'] ?? null,
            salary_currency: $data['salary_currency'] ?? null,
            location: $data['location'] ?? null,
            job_type: $data['job_type'] ?? null,
            is_active: $data['is_active'] ?? null,
            translations: $data['translations'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'company_id' => $this->company_id,
            'category_id' => $this->category_id,
            'salary_from' => $this->salary_from,
            'salary_to' => $this->salary_to,
            'salary_currency' => $this->salary_currency,
            'location' => $this->location,
            'job_type' => $this->job_type,
            'is_active' => $this->is_active,
            'translations' => $this->translations,
        ], fn($value) => $value !== null);
    }
}

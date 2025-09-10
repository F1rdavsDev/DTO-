<?php

namespace App\DTOs;

class JobPostFilterDTO
{
    public function __construct(
        public ?string $title = null,
        public ?string $location = null,
        public ?string $category = null,
        public ?float $salary_from = null,
        public ?float $salary_to = null,
        public ?string $job_type = null,
        public ?bool $is_active = null,
        public ?int $per_page = 20,
        public ?int $page = 1,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            title: $data['title'] ?? null,
            location: $data['location'] ?? null,
            category: $data['category'] ?? null,
            salary_from: isset($data['salary_from']) ? (float) $data['salary_from'] : null,
            salary_to: isset($data['salary_to']) ? (float) $data['salary_to'] : null,
            job_type: $data['job_type'] ?? null,
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            per_page: isset($data['per_page']) ? (int) $data['per_page'] : 20,
            page: isset($data['page']) ? (int) $data['page'] : 1,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'title' => $this->title,
            'location' => $this->location,
            'category' => $this->category,
            'salary_from' => $this->salary_from,
            'salary_to' => $this->salary_to,
            'job_type' => $this->job_type,
            'is_active' => $this->is_active,
            'per_page' => $this->per_page,
            'page' => $this->page,
        ], fn($value) => $value !== null);
    }
}

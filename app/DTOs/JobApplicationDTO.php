<?php

namespace App\DTOs;

class JobApplicationDTO
{
    public function __construct(
        public ?int $id = null,
        public ?int $user_id = null,
        public ?int $job_post_id = null,
        public ?string $cover_letter = null,
        public ?string $resume = null,
        public ?string $status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            user_id: $data['user_id'] ?? null,
            job_post_id: $data['job_post_id'] ?? null,
            cover_letter: $data['cover_letter'] ?? null,
            resume: $data['resume'] ?? null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'job_post_id' => $this->job_post_id,
            'cover_letter' => $this->cover_letter,
            'resume' => $this->resume,
            'status' => $this->status,
        ], fn($value) => $value !== null);
    }
}

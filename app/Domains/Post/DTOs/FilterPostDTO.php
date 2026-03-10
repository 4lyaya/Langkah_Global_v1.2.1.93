<?php

declare(strict_types=1);

namespace App\Domains\Post\DTOs;

final readonly class FilterPostDTO
{
    public function __construct(
        public ?string $search    = null,
        public ?bool   $isPublic  = null,
        public ?int    $userId    = null,
        public ?string $fromDate  = null,
        public ?string $toDate    = null,
        public int     $perPage   = 10,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            search:   $data['search'] ?? null,
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : null,
            userId:   isset($data['user_id']) ? (int) $data['user_id'] : null,
            fromDate: $data['from_date'] ?? null,
            toDate:   $data['to_date'] ?? null,
            perPage:  (int) ($data['per_page'] ?? 10),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'search'    => $this->search,
            'is_public' => $this->isPublic,
            'user_id'   => $this->userId,
            'from_date' => $this->fromDate,
            'to_date'   => $this->toDate,
            'per_page'  => $this->perPage,
        ], fn($v) => $v !== null);
    }
}

<?php

declare(strict_types=1);

namespace App\Domains\User\DTOs;

final readonly class SearchUserDTO
{
    public function __construct(
        public string $query,
        public int    $limit  = 20,
        public int    $offset = 0,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            query:  trim($data['query']),
            limit:  (int) ($data['limit'] ?? 20),
            offset: (int) ($data['offset'] ?? 0),
        );
    }
}

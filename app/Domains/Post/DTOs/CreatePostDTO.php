<?php

declare(strict_types=1);

namespace App\Domains\Post\DTOs;

final readonly class CreatePostDTO
{
    public function __construct(
        public int     $userId,
        public ?string $content  = null,
        public ?string $image    = null,
        public bool    $isPublic = true,
    ) {}

    public static function fromRequest(array $data, int $userId): self
    {
        return new self(
            userId:   $userId,
            content:  $data['content'] ?? null,
            image:    $data['image'] ?? null,
            isPublic: (bool) ($data['is_public'] ?? true),
        );
    }
}

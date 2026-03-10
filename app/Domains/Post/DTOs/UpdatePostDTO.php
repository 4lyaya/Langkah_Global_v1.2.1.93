<?php

declare(strict_types=1);

namespace App\Domains\Post\DTOs;

final readonly class UpdatePostDTO
{
    public function __construct(
        public ?string $content     = null,
        public ?string $image       = null,
        public ?bool   $isPublic    = null,
        public bool    $removeImage = false,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            content:     $data['content'] ?? null,
            image:       $data['image'] ?? null,
            isPublic:    isset($data['is_public']) ? (bool) $data['is_public'] : null,
            removeImage: (bool) ($data['remove_image'] ?? false),
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Domains\Comment\DTOs;

final readonly class UpdateCommentDTO
{
    public function __construct(
        public ?string $content     = null,
        public ?string $image       = null,
        public bool    $removeImage = false,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            content:     $data['content'] ?? null,
            image:       $data['image'] ?? null,
            removeImage: (bool) ($data['remove_image'] ?? false),
        );
    }
}

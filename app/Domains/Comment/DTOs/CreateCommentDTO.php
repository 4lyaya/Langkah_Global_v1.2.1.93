<?php

declare(strict_types=1);

namespace App\Domains\Comment\DTOs;

final readonly class CreateCommentDTO
{
    public function __construct(
        public int     $userId,
        public int     $postId,
        public ?string $content  = null,
        public ?string $image    = null,
        public ?int    $parentId = null,
    ) {}

    public static function fromRequest(array $data, int $userId, int $postId): self
    {
        return new self(
            userId:   $userId,
            postId:   $postId,
            content:  $data['content'] ?? null,
            image:    $data['image'] ?? null,
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
        );
    }
}

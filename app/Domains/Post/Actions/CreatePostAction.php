<?php

declare(strict_types=1);

namespace App\Domains\Post\Actions;

use App\Core\Contracts\PostRepositoryInterface;
use App\Domains\Post\DTOs\CreatePostDTO;
use App\Domains\Post\Models\Post;

final class CreatePostAction
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
    ) {}

    public function execute(CreatePostDTO $dto): Post
    {
        return $this->posts->create([
            'user_id'   => $dto->userId,
            'content'   => $dto->content,
            'image'     => $dto->image,
            'is_public' => $dto->isPublic,
        ]);
    }
}

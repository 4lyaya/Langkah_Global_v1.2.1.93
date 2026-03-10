<?php

declare(strict_types=1);

namespace App\Domains\Comment\Actions;

use App\Core\Contracts\CommentRepositoryInterface;
use App\Domains\Comment\DTOs\CreateCommentDTO;
use App\Domains\Comment\Models\Comment;

final class CreateCommentAction
{
    public function __construct(
        private readonly CommentRepositoryInterface $comments,
    ) {}

    public function execute(CreateCommentDTO $dto): Comment
    {
        return $this->comments->create([
            'user_id'   => $dto->userId,
            'post_id'   => $dto->postId,
            'content'   => $dto->content,
            'image'     => $dto->image,
            'parent_id' => $dto->parentId,
        ]);
    }
}

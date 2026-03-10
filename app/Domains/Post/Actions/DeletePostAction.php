<?php

declare(strict_types=1);

namespace App\Domains\Post\Actions;

use App\Core\Contracts\PostRepositoryInterface;
use App\Core\Exceptions\PostException;
use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;

final class DeletePostAction
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
    ) {}

    public function execute(Post $post, User $actor): void
    {
        if ($post->user_id !== $actor->id && !$actor->isAdmin()) {
            throw PostException::notAuthorized();
        }
        $this->posts->delete($post->id);
    }
}

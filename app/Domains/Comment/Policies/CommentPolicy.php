<?php

declare(strict_types=1);

namespace App\Domains\Comment\Policies;

use App\Domains\Comment\Models\Comment;
use App\Domains\User\Models\User;

final class CommentPolicy
{
    public function update(User $user, Comment $comment): bool { return $comment->user_id === $user->id; }
    public function delete(User $user, Comment $comment): bool
    {
        return $comment->user_id === $user->id
            || $comment->post->user_id === $user->id
            || $user->isAdmin();
    }
}

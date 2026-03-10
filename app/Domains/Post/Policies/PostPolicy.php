<?php

declare(strict_types=1);

namespace App\Domains\Post\Policies;

use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;

final class PostPolicy
{
    public function view(User $user, Post $post): bool
    {
        if ($post->is_public) return true;
        return $post->user_id === $user->id
            || $post->user->followers()->where('follower_id', $user->id)->exists();
    }

    public function update(User $user, Post $post): bool { return $post->user_id === $user->id; }
    public function delete(User $user, Post $post): bool { return $post->user_id === $user->id || $user->isAdmin(); }
}

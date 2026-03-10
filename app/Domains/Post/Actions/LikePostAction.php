<?php

declare(strict_types=1);

namespace App\Domains\Post\Actions;

use App\Domains\Post\Models\Like;
use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;

final class LikePostAction
{
    public function execute(Post $post, User $user): bool
    {
        $like = Like::firstOrCreate(['user_id' => $user->id, 'post_id' => $post->id]);
        return $like->wasRecentlyCreated;
    }
}

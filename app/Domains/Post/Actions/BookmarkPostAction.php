<?php

declare(strict_types=1);

namespace App\Domains\Post\Actions;

use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;

final class BookmarkPostAction
{
    public function execute(Post $post, User $user): bool
    {
        $exists = DB::table('bookmarks')
            ->where('user_id', $user->id)
            ->where('post_id', $post->id)
            ->exists();

        if ($exists) {
            DB::table('bookmarks')->where('user_id', $user->id)->where('post_id', $post->id)->delete();
            return false;
        }

        DB::table('bookmarks')->insert([
            'user_id'    => $user->id,
            'post_id'    => $post->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return true;
    }
}

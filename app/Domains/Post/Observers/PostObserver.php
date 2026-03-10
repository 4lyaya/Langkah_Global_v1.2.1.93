<?php

declare(strict_types=1);

namespace App\Domains\Post\Observers;

use App\Domains\Post\Models\Post;
use Illuminate\Support\Facades\Storage;

final class PostObserver
{
    public function deleting(Post $post): void
    {
        $post->allComments()->delete();
        $post->likes()->delete();

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
    }
}

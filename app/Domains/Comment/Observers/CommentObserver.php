<?php

declare(strict_types=1);

namespace App\Domains\Comment\Observers;

use App\Domains\Comment\Models\Comment;
use Illuminate\Support\Facades\Storage;

final class CommentObserver
{
    public function deleting(Comment $comment): void
    {
        $comment->replies()->each(fn($reply) => $reply->delete());
        $comment->likes()->delete();

        if ($comment->image) {
            Storage::disk('public')->delete($comment->image);
        }
    }
}

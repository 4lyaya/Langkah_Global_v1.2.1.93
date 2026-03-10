<?php

declare(strict_types=1);

namespace App\Domains\Comment\Services;

use App\Core\Contracts\CommentRepositoryInterface;
use App\Domains\Comment\Actions\CreateCommentAction;
use App\Domains\Comment\DTOs\CreateCommentDTO;
use App\Domains\Comment\Models\Comment;
use App\Domains\Post\Models\Like;
use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Storage;

final class CommentService
{
    public function __construct(
        private readonly CommentRepositoryInterface $comments,
        private readonly CreateCommentAction        $create,
    ) {}

    public function create(CreateCommentDTO $dto): Comment
    {
        return $this->create->execute($dto);
    }

    public function update(Comment $comment, User $actor, array $data): Comment
    {
        $updateData = ['content' => $data['content'] ?? $comment->content];

        if (!empty($data['image_file'])) {
            if ($comment->image) Storage::disk('public')->delete($comment->image);
            $updateData['image'] = $data['image_file']->store('comments', 'public');
        } elseif (!empty($data['remove_image']) && $comment->image) {
            Storage::disk('public')->delete($comment->image);
            $updateData['image'] = null;
        }

        return $this->comments->update($comment->id, $updateData);
    }

    public function delete(Comment $comment, User $actor): void
    {
        $this->comments->delete($comment->id);
    }

    public function toggleLike(Comment $comment, User $user): array
    {
        $like = Like::firstOrCreate(['user_id' => $user->id, 'comment_id' => $comment->id]);
        $liked = $like->wasRecentlyCreated;

        if (!$liked) {
            Like::where('user_id', $user->id)->where('comment_id', $comment->id)->delete();
        }

        return ['liked' => $liked, 'likes_count' => $comment->likes()->count()];
    }
}

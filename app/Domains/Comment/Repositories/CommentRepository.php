<?php

declare(strict_types=1);

namespace App\Domains\Comment\Repositories;

use App\Core\Abstracts\BaseRepository;
use App\Core\Contracts\CommentRepositoryInterface;
use App\Domains\Comment\Models\Comment;
use Illuminate\Support\Collection;

final class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    protected function model(): string
    {
        return Comment::class;
    }

    public function getForPost(int $postId): Collection
    {
        return $this->query()
            ->where('post_id', $postId)
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->withCount('likes')
            ->latest()
            ->get();
    }
}

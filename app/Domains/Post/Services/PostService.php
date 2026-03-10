<?php

declare(strict_types=1);

namespace App\Domains\Post\Services;

use App\Core\Contracts\PostRepositoryInterface;
use App\Domains\Post\Actions\CreatePostAction;
use App\Domains\Post\Actions\DeletePostAction;
use App\Domains\Post\Actions\LikePostAction;
use App\Domains\Post\Actions\UnlikePostAction;
use App\Domains\Post\Actions\UpdatePostAction;
use App\Domains\Post\DTOs\CreatePostDTO;
use App\Domains\Post\DTOs\UpdatePostDTO;
use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class PostService
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
        private readonly CreatePostAction        $create,
        private readonly UpdatePostAction        $update,
        private readonly DeletePostAction        $delete,
        private readonly LikePostAction          $like,
        private readonly UnlikePostAction        $unlike,
    ) {}

    public function getTimeline(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->posts->getTimeline($userId, $perPage);
    }

    public function create(CreatePostDTO $dto): Post
    {
        return $this->create->execute($dto);
    }

    public function update(Post $post, UpdatePostDTO $dto, User $actor): Post
    {
        return $this->update->execute($post, $dto, $actor);
    }

    public function delete(Post $post, User $actor): void
    {
        $this->delete->execute($post, $actor);
    }

    public function toggleLike(Post $post, User $user): array
    {
        $liked = $this->like->execute($post, $user);
        if (!$liked) {
            $this->unlike->execute($post, $user);
        }
        return [
            'liked'       => $liked,
            'likes_count' => $post->likes()->count(),
        ];
    }

    public function storeImage(UploadedFile $file): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('posts', $filename, 'public');
    }

    public function paginateAdmin(array $filters): LengthAwarePaginator
    {
        return $this->posts->paginateWithFilters($filters);
    }

    public function topByEngagement(int $limit = 10): Collection
    {
        return $this->posts->getTopByEngagement($limit);
    }
}

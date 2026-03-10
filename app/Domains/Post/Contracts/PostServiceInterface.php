<?php

declare(strict_types=1);

namespace App\Domains\Post\Contracts;

use App\Domains\Post\DTOs\CreatePostDTO;
use App\Domains\Post\DTOs\UpdatePostDTO;
use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostServiceInterface
{
    public function getTimeline(int $userId, int $perPage): LengthAwarePaginator;
    public function create(CreatePostDTO $dto): Post;
    public function update(Post $post, UpdatePostDTO $dto, User $actor): Post;
    public function delete(Post $post, User $actor): void;
    public function toggleLike(Post $post, User $user): array;
}

<?php

declare(strict_types=1);

namespace App\Domains\Post\Actions;

use App\Core\Contracts\PostRepositoryInterface;
use App\Core\Exceptions\PostException;
use App\Domains\Post\DTOs\UpdatePostDTO;
use App\Domains\Post\Models\Post;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Storage;

final class UpdatePostAction
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
    ) {}

    public function execute(Post $post, UpdatePostDTO $dto, User $actor): Post
    {
        if ($post->user_id !== $actor->id) throw PostException::notAuthorized();

        $data = array_filter([
            'content'   => $dto->content,
            'is_public' => $dto->isPublic,
        ], fn($v) => $v !== null);

        if ($dto->image !== null) {
            if ($post->image) Storage::disk('public')->delete($post->image);
            $data['image'] = $dto->image;
        } elseif ($dto->removeImage && $post->image) {
            Storage::disk('public')->delete($post->image);
            $data['image'] = null;
        }

        return $this->posts->update($post->id, $data);
    }
}

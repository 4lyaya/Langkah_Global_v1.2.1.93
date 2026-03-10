<?php

declare(strict_types=1);

namespace App\Domains\Post\Resources;

use App\Domains\User\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'content'     => $this->content,
            'image_url'   => $this->image ? asset('storage/' . $this->image) : null,
            'is_public'   => $this->is_public,
            'user'        => new UserResource($this->whenLoaded('user')),
            'stats' => [
                'likes_count'    => $this->whenCounted('likes'),
                'comments_count' => $this->whenCounted('comments'),
            ],
            'is_liked'    => $this->when(
                $request->user() !== null,
                fn() => $this->isLikedBy($request->user()),
            ),
            'created_at'  => $this->created_at?->toIso8601String(),
            'human_time'  => $this->created_at?->diffForHumans(),
        ];
    }
}

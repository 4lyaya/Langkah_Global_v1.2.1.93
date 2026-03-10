<?php

declare(strict_types=1);

namespace App\Domains\User\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'username'          => $this->username,
            'email'             => $this->when($request->user()?->isAdmin(), $this->email),
            'bio'               => $this->bio,
            'website'           => $this->website,
            'profile_photo_url' => $this->profile_photo_url,
            'language'          => $this->language,
            'is_private'        => $this->is_private,
            'is_admin'          => $this->isAdmin(),
            'is_super_admin'    => $this->isSuperAdmin(),
            'stats' => [
                'posts_count'     => $this->whenCounted('posts'),
                'followers_count' => $this->whenCounted('followers'),
                'following_count' => $this->whenCounted('following'),
            ],
            'is_following'      => $this->when(
                $request->user() !== null,
                fn() => $request->user()?->isFollowing($this->resource),
            ),
            'joined_at'         => $this->created_at?->toDateString(),
        ];
    }
}

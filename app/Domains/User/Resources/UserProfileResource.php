<?php

declare(strict_types=1);

namespace App\Domains\User\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Full profile resource — includes private info for the authenticated user.
 */
final class UserProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isOwner = $request->user()?->id === $this->id;

        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'username'          => $this->username,
            'email'             => $this->when($isOwner, $this->email),
            'phone'             => $this->when($isOwner, $this->phone),
            'birthdate'         => $this->when($isOwner, $this->birthdate?->toDateString()),
            'bio'               => $this->bio,
            'website'           => $this->website,
            'profile_photo_url' => $this->profile_photo_url,
            'language'          => $this->language,
            'is_private'        => $this->is_private,
            'dark_mode'         => $this->when($isOwner, $this->dark_mode),
            'is_admin'          => $this->isAdmin(),
            'is_super_admin'    => $this->isSuperAdmin(),
            'permissions'       => $this->when($isOwner && $this->isAdmin(), $this->permissions),
            'stats' => [
                'posts_count'          => $this->when($this->relationLoaded('posts') || isset($this->posts_count), $this->posts_count ?? $this->posts()->count()),
                'followers_count'      => $this->when($this->relationLoaded('followers') || isset($this->followers_count), $this->followers_count ?? $this->followers()->count()),
                'following_count'      => $this->when($this->relationLoaded('following') || isset($this->following_count), $this->following_count ?? $this->following()->count()),
                'unread_notifications' => $this->when($isOwner, fn() => $this->unreadNotificationsCount()),
            ],
            'is_following'      => $this->when(!$isOwner && $request->user(), fn() => $request->user()->isFollowing($this->resource)),
            'is_followed_by'    => $this->when(!$isOwner && $request->user(), fn() => $this->isFollowedBy($request->user())),
            'joined_at'         => $this->created_at?->toDateString(),
            'joined_human'      => $this->created_at?->diffForHumans(),
        ];
    }
}

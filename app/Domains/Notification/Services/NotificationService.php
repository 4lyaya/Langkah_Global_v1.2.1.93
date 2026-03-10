<?php

declare(strict_types=1);

namespace App\Domains\Notification\Services;

use App\Core\Contracts\NotificationRepositoryInterface;
use App\Core\Enums\NotificationTypeEnum;
use App\Domains\Notification\Actions\CreateNotificationAction;
use App\Domains\Notification\Contracts\NotificationServiceInterface;
use App\Domains\Notification\DTOs\CreateNotificationDTO;
use App\Domains\Notification\Models\Notification;
use App\Domains\User\Models\User;

final class NotificationService implements NotificationServiceInterface
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notifications,
        private readonly CreateNotificationAction        $create,
    ) {}

    public function notifyPostLike(User $owner, User $actor, int $postId): void
    {
        if ($owner->id === $actor->id) return;

        $this->create->execute(new CreateNotificationDTO(
            userId: $owner->id,
            type:   NotificationTypeEnum::PostLike,
            data:   [
                'message' => "{$actor->username} liked your post",
                'post_id' => $postId,
                'actor'   => $actor->username,
                'icon'    => NotificationTypeEnum::PostLike->icon(),
            ],
        ));
    }

    public function notifyNewComment(User $owner, User $actor, int $postId, int $commentId): void
    {
        if ($owner->id === $actor->id) return;

        $this->create->execute(new CreateNotificationDTO(
            userId: $owner->id,
            type:   NotificationTypeEnum::NewComment,
            data:   [
                'message'    => "{$actor->username} commented on your post",
                'post_id'    => $postId,
                'comment_id' => $commentId,
                'actor'      => $actor->username,
                'icon'       => NotificationTypeEnum::NewComment->icon(),
            ],
        ));
    }

    public function notifyCommentReply(User $owner, User $actor, int $postId, int $commentId): void
    {
        if ($owner->id === $actor->id) return;

        $this->create->execute(new CreateNotificationDTO(
            userId: $owner->id,
            type:   NotificationTypeEnum::CommentReply,
            data:   [
                'message'    => "{$actor->username} replied to your comment",
                'post_id'    => $postId,
                'comment_id' => $commentId,
                'actor'      => $actor->username,
                'icon'       => NotificationTypeEnum::CommentReply->icon(),
            ],
        ));
    }

    public function notifyNewFollower(User $owner, User $actor): void
    {
        if ($owner->id === $actor->id) return;

        $this->create->execute(new CreateNotificationDTO(
            userId: $owner->id,
            type:   NotificationTypeEnum::NewFollower,
            data:   [
                'message'     => "{$actor->username} started following you",
                'follower_id' => $actor->id,
                'actor'       => $actor->username,
                'icon'        => NotificationTypeEnum::NewFollower->icon(),
            ],
        ));
    }

    public function notifyNewPost(User $follower, User $poster, int $postId): void
    {
        $this->create->execute(new CreateNotificationDTO(
            userId: $follower->id,
            type:   NotificationTypeEnum::NewPost,
            data:   [
                'message' => "{$poster->username} posted something new",
                'post_id' => $postId,
                'actor'   => $poster->username,
                'icon'    => NotificationTypeEnum::NewPost->icon(),
            ],
        ));
    }

    public function markAllRead(User $user): void
    {
        $this->notifications->markAllReadForUser($user->id);
    }

    public function clearAll(User $user): void
    {
        $this->notifications->clearForUser($user->id);
    }

    public function countUnread(User $user): int
    {
        return $this->notifications->countUnread($user->id);
    }
}

<?php

declare(strict_types=1);

namespace App\Domains\Notification\Contracts;

use App\Domains\Notification\Models\Notification;
use App\Domains\User\Models\User;

interface NotificationServiceInterface
{
    public function notifyPostLike(User $owner, User $actor, int $postId): void;
    public function notifyNewComment(User $owner, User $actor, int $postId, int $commentId): void;
    public function notifyNewFollower(User $owner, User $actor): void;
    public function markAllRead(User $user): void;
    public function clearAll(User $user): void;
}

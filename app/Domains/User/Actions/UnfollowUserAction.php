<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Core\Exceptions\UserException;
use App\Domains\User\Models\User;

final class UnfollowUserAction
{
    public function execute(User $follower, User $target): void
    {
        if (!$follower->isFollowing($target)) throw UserException::notFollowing();
        $follower->following()->detach($target->id);
    }
}

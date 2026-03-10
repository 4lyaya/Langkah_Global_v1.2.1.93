<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Core\Exceptions\UserException;
use App\Domains\User\Models\User;

final class FollowUserAction
{
    public function execute(User $follower, User $target): void
    {
        if ($follower->id === $target->id) throw UserException::cannotFollowSelf();
        if ($follower->isFollowing($target)) throw UserException::alreadyFollowing();
        $follower->following()->attach($target->id);
    }
}

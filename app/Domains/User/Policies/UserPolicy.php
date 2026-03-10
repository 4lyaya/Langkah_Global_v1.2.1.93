<?php

declare(strict_types=1);

namespace App\Domains\User\Policies;

use App\Domains\User\Models\User;

final class UserPolicy
{
    public function update(User $actor, User $target): bool
    {
        return $actor->id === $target->id || $actor->isSuperAdmin();
    }

    public function delete(User $actor, User $target): bool
    {
        return $actor->isSuperAdmin() && $actor->id !== $target->id;
    }

    public function viewAdmin(User $actor, User $target): bool
    {
        return $actor->isAdmin();
    }
}

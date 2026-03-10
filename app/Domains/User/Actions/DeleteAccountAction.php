<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Core\Exceptions\UserException;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Auth;

final class DeleteAccountAction
{
    public function execute(User $user, User $actor): void
    {
        if ($user->isSuperAdmin()) {
            throw UserException::notFound(); // Use generic message for security
        }

        $user->delete();

        if ($actor->id === $user->id) {
            Auth::logout();
        }
    }
}

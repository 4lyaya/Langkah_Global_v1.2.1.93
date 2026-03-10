<?php

declare(strict_types=1);

namespace App\Domains\User\Observers;

use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Storage;

final class UserObserver
{
    public function deleting(User $user): void
    {
        $user->posts()->delete();
        $user->comments()->delete();
        $user->customNotifications()->delete();
        $user->followers()->detach();
        $user->following()->detach();

        if ($user->admin) {
            $user->admin()->delete();
        }

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }
    }
}

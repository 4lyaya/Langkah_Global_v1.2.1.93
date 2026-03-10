<?php

declare(strict_types=1);

namespace App\Domains\Notification\Observers;

use App\Domains\Notification\Models\Notification;

final class NotificationObserver
{
    public function created(Notification $notification): void
    {
        // Could dispatch a broadcast event here for real-time notifications
        // broadcast(new NotificationCreated($notification))->toOthers();
    }
}

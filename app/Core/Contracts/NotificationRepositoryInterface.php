<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use App\Domains\Notification\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;

interface NotificationRepositoryInterface extends RepositoryInterface
{
    public function getForUser(int $userId, int $perPage = 20): LengthAwarePaginator;
    public function markAllReadForUser(int $userId): void;
    public function clearForUser(int $userId): void;
    public function countUnread(int $userId): int;
}

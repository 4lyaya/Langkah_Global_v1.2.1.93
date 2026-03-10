<?php

declare(strict_types=1);

namespace App\Domains\Notification\Repositories;

use App\Core\Abstracts\BaseRepository;
use App\Core\Contracts\NotificationRepositoryInterface;
use App\Domains\Notification\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;

final class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface
{
    protected function model(): string
    {
        return Notification::class;
    }

    public function getForUser(int $userId, int $perPage = 20): LengthAwarePaginator
    {
        return $this->query()
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function markAllReadForUser(int $userId): void
    {
        $this->query()
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function clearForUser(int $userId): void
    {
        $this->query()->where('user_id', $userId)->delete();
    }

    public function countUnread(int $userId): int
    {
        return $this->query()
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();
    }
}

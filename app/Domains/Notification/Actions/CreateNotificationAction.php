<?php

declare(strict_types=1);

namespace App\Domains\Notification\Actions;

use App\Core\Contracts\NotificationRepositoryInterface;
use App\Domains\Notification\DTOs\CreateNotificationDTO;
use App\Domains\Notification\Models\Notification;

final class CreateNotificationAction
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notifications,
    ) {}

    public function execute(CreateNotificationDTO $dto): Notification
    {
        return $this->notifications->create([
            'user_id' => $dto->userId,
            'type'    => $dto->type->value,
            'data'    => $dto->data,
        ]);
    }
}

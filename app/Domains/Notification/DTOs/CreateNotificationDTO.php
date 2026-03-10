<?php

declare(strict_types=1);

namespace App\Domains\Notification\DTOs;

use App\Core\Enums\NotificationTypeEnum;

final readonly class CreateNotificationDTO
{
    public function __construct(
        public int                  $userId,
        public NotificationTypeEnum $type,
        public array                $data = [],
    ) {}
}

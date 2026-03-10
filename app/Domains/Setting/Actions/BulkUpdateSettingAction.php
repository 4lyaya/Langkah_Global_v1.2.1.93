<?php

declare(strict_types=1);

namespace App\Domains\Setting\Actions;

use App\Domains\Setting\Contracts\SettingServiceInterface;
use App\Domains\Setting\DTOs\BulkUpdateSettingDTO;

final class BulkUpdateSettingAction
{
    public function __construct(
        private readonly SettingServiceInterface $settings,
    ) {}

    public function execute(BulkUpdateSettingDTO $dto): void
    {
        $this->settings->bulkUpdate($dto->settings);
    }
}

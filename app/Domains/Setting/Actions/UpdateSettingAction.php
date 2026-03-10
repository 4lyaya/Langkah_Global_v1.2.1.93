<?php

declare(strict_types=1);

namespace App\Domains\Setting\Actions;

use App\Domains\Setting\Contracts\SettingServiceInterface;
use App\Domains\Setting\DTOs\UpdateSettingDTO;

final class UpdateSettingAction
{
    public function __construct(
        private readonly SettingServiceInterface $settings,
    ) {}

    public function execute(UpdateSettingDTO $dto): void
    {
        $this->settings->set($dto->key, $dto->value);
    }
}

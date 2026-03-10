<?php

declare(strict_types=1);

namespace App\Domains\Setting\DTOs;

final readonly class BulkUpdateSettingDTO
{
    /** @param array<string, mixed> $settings */
    public function __construct(
        public array $settings,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(settings: $data['settings'] ?? $data);
    }
}

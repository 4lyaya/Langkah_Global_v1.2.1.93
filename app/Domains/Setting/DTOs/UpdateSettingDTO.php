<?php

declare(strict_types=1);

namespace App\Domains\Setting\DTOs;

final readonly class UpdateSettingDTO
{
    public function __construct(
        public string $key,
        public mixed  $value,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            key:   $data['key'],
            value: $data['value'],
        );
    }
}

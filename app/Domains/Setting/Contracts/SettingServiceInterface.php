<?php

declare(strict_types=1);

namespace App\Domains\Setting\Contracts;

interface SettingServiceInterface
{
    public function get(string $key, mixed $default = null): mixed;
    public function set(string $key, mixed $value): void;
    public function bulkUpdate(array $settings): void;
    public function all(): array;
}

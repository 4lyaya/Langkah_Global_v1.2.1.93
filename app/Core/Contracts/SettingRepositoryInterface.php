<?php

declare(strict_types=1);

namespace App\Core\Contracts;

interface SettingRepositoryInterface
{
    public function get(string $key, mixed $default = null): mixed;
    public function set(string $key, mixed $value): void;
    public function all(): array;
}

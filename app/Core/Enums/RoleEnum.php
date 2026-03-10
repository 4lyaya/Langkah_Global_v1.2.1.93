<?php

declare(strict_types=1);

namespace App\Core\Enums;

enum RoleEnum: string
{
    case Admin      = 'admin';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match($this) {
            self::Admin      => 'Admin',
            self::SuperAdmin => 'Super Admin',
        };
    }

    public function isSuper(): bool
    {
        return $this === self::SuperAdmin;
    }
}

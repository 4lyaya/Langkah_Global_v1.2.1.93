<?php

declare(strict_types=1);

namespace App\Domains\Admin\Services;

use App\Core\Enums\PermissionEnum;
use App\Domains\Admin\Models\Admin;
use App\Domains\User\Models\User;

final class PermissionService
{
    public function userHasPermission(User $user, string $permission): bool
    {
        return $user->hasPermission($permission);
    }

    public function userHasAnyPermission(User $user, array $permissions): bool
    {
        return $user->hasAnyPermission($permissions);
    }

    public function getAvailablePermissions(): array
    {
        return Admin::getAvailablePermissions();
    }

    public function validatePermissions(array $permissions): bool
    {
        $valid = array_column(PermissionEnum::cases(), 'value');
        foreach ($permissions as $p) {
            if (!in_array($p, $valid, true)) return false;
        }
        return true;
    }
}

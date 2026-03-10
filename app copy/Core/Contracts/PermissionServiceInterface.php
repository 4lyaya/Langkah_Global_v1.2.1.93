<?php

namespace App\Core\Contracts;

use App\Domains\User\Models\User;

interface PermissionServiceInterface
{
    public function userHasPermission(User $user, string $permission): bool;
    public function userHasAnyPermission(User $user, array $permissions): bool;
    public function userHasAllPermissions(User $user, array $permissions): bool;
    public function getAvailablePermissions(): array;
    public function getDefaultPermissions(string $role): array;
    public function validatePermissions(array $permissions): bool;
}

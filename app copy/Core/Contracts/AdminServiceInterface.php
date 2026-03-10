<?php

namespace App\Core\Contracts;

use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminServiceInterface
{
    public function getAllAdmins(array $filters = []): LengthAwarePaginator;
    public function createAdmin(array $data): User;
    public function updateAdmin(int $adminId, array $data): User;
    public function deleteAdmin(int $adminId): bool;
    public function restoreAdmin(int $adminId): bool;
    public function getAdminStats(): array;
    public function hasPermission(User $user, string $permission): bool;
}

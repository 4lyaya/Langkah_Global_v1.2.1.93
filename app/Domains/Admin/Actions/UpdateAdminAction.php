<?php

declare(strict_types=1);

namespace App\Domains\Admin\Actions;

use App\Core\Contracts\AdminRepositoryInterface;
use App\Core\Exceptions\AdminException;
use App\Domains\Admin\DTOs\UpdateAdminDTO;
use App\Domains\Admin\Models\Admin;
use App\Domains\Admin\Services\PermissionService;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;

final class UpdateAdminAction
{
    public function __construct(
        private readonly AdminRepositoryInterface $admins,
        private readonly PermissionService        $permissions,
    ) {}

    public function execute(Admin $admin, UpdateAdminDTO $dto, User $actor): User
    {
        if ($admin->user_id === $actor->id) throw AdminException::cannotModifyOwnRecord();

        if (
            $admin->role === 'super_admin'
            && $dto->role->value !== 'super_admin'
            && $this->admins->getSuperAdminCount() <= 1
        ) {
            throw AdminException::cannotDemoteOnlySuperAdmin();
        }

        $perms = !empty($dto->permissions) ? $dto->permissions : $admin->permissions;

        if (!$this->permissions->validatePermissions($perms)) {
            throw AdminException::invalidPermissions();
        }

        return DB::transaction(function () use ($admin, $dto, $perms) {
            $this->admins->update($admin->id, [
                'role'        => $dto->role->value,
                'permissions' => $perms,
            ]);
            return $admin->user->load('admin');
        });
    }
}

<?php

declare(strict_types=1);

namespace App\Domains\Admin\Actions;

use App\Core\Contracts\AdminRepositoryInterface;
use App\Core\Exceptions\AdminException;
use App\Domains\Admin\DTOs\CreateAdminDTO;
use App\Domains\Admin\Models\Admin;
use App\Domains\Admin\Services\PermissionService;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;

final class CreateAdminAction
{
    public function __construct(
        private readonly AdminRepositoryInterface $admins,
        private readonly PermissionService        $permissions,
    ) {}

    public function execute(CreateAdminDTO $dto): User
    {
        $user = User::find($dto->userId) ?? throw AdminException::notFound();

        if ($user->isAdmin()) throw AdminException::alreadyAdmin();

        $perms = !empty($dto->permissions)
            ? $dto->permissions
            : Admin::getDefaultPermissions($dto->role->value);

        if (!$this->permissions->validatePermissions($perms)) {
            throw AdminException::invalidPermissions();
        }

        return DB::transaction(function () use ($user, $dto, $perms) {
            $this->admins->create([
                'user_id'     => $user->id,
                'role'        => $dto->role->value,
                'permissions' => $perms,
            ]);
            return $user->load('admin');
        });
    }
}

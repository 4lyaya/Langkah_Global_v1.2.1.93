<?php

declare(strict_types=1);

namespace App\Domains\Admin\Actions;

use App\Core\Contracts\AdminRepositoryInterface;
use App\Core\Exceptions\AdminException;
use App\Domains\Admin\Models\Admin;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;

final class DeleteAdminAction
{
    public function __construct(
        private readonly AdminRepositoryInterface $admins,
    ) {}

    public function execute(Admin $admin, User $actor): void
    {
        if ($admin->user_id === $actor->id) throw AdminException::cannotDeleteOwnRecord();

        if ($admin->role === 'super_admin' && $this->admins->getSuperAdminCount() <= 1) {
            throw AdminException::cannotDeleteOnlySuperAdmin();
        }

        DB::transaction(fn() => $admin->forceDelete());
    }
}

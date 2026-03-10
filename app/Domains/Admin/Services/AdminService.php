<?php

declare(strict_types=1);

namespace App\Domains\Admin\Services;

use App\Core\Contracts\AdminRepositoryInterface;
use App\Domains\Admin\Actions\CreateAdminAction;
use App\Domains\Admin\Actions\DeleteAdminAction;
use App\Domains\Admin\Actions\UpdateAdminAction;
use App\Domains\Admin\Contracts\AdminServiceInterface;
use App\Domains\Admin\DTOs\CreateAdminDTO;
use App\Domains\Admin\DTOs\UpdateAdminDTO;
use App\Domains\Admin\Models\Admin;
use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

final class AdminService implements AdminServiceInterface
{
    public function __construct(
        private readonly AdminRepositoryInterface $admins,
        private readonly CreateAdminAction        $create,
        private readonly UpdateAdminAction        $update,
        private readonly DeleteAdminAction        $delete,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->admins->paginateWithFilters($filters);
    }

    public function create(CreateAdminDTO $dto): User
    {
        return $this->create->execute($dto);
    }

    public function update(Admin $admin, UpdateAdminDTO $dto, User $actor): User
    {
        return $this->update->execute($admin, $dto, $actor);
    }

    public function delete(Admin $admin, User $actor): void
    {
        $this->delete->execute($admin, $actor);
    }

    public function getStats(): array
    {
        return [
            'total_admins'   => Admin::count(),
            'super_admins'   => Admin::where('role', 'super_admin')->count(),
            'regular_admins' => Admin::where('role', 'admin')->count(),
        ];
    }
}

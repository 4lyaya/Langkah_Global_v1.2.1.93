<?php

declare(strict_types=1);

namespace App\Domains\Admin\Contracts;

use App\Domains\Admin\DTOs\CreateAdminDTO;
use App\Domains\Admin\DTOs\UpdateAdminDTO;
use App\Domains\Admin\Models\Admin;
use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminServiceInterface
{
    public function paginate(array $filters): LengthAwarePaginator;
    public function create(CreateAdminDTO $dto): User;
    public function update(Admin $admin, UpdateAdminDTO $dto, User $actor): User;
    public function delete(Admin $admin, User $actor): void;
    public function getStats(): array;
}

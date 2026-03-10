<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use App\Domains\Admin\Models\Admin;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminRepositoryInterface extends RepositoryInterface
{
    public function findByUserId(int $userId): ?Admin;
    public function getSuperAdminCount(): int;
    public function paginateWithFilters(array $filters): LengthAwarePaginator;
}

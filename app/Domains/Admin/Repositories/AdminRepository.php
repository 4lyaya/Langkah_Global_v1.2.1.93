<?php

declare(strict_types=1);

namespace App\Domains\Admin\Repositories;

use App\Core\Abstracts\BaseRepository;
use App\Core\Contracts\AdminRepositoryInterface;
use App\Domains\Admin\Models\Admin;
use Illuminate\Pagination\LengthAwarePaginator;

final class AdminRepository extends BaseRepository implements AdminRepositoryInterface
{
    protected function model(): string
    {
        return Admin::class;
    }

    public function findByUserId(int $userId): ?Admin
    {
        return $this->query()->where('user_id', $userId)->first();
    }

    public function getSuperAdminCount(): int
    {
        return $this->query()->where('role', 'super_admin')->count();
    }

    public function paginateWithFilters(array $filters): LengthAwarePaginator
    {
        $q = $this->query()->with([
            'user' => fn($q) => $q->withCount(['posts', 'followers']),
        ]);

        if (isset($filters['role']) && $filters['role'] !== 'all') {
            $q->where('role', $filters['role']);
        }

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->whereHas('user', fn($q) => $q
                ->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
            );
        }

        return $q->latest()->paginate((int) ($filters['per_page'] ?? 20));
    }
}

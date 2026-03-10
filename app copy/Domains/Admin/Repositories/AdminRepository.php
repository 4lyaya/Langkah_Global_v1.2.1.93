<?php

namespace App\Domains\Admin\Repositories;

use App\Domains\Admin\Models\Admin;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AdminRepository
{
    /**
     * Get all admins with filters
     */
    public function getAllAdmins(array $filters = []): LengthAwarePaginator
    {
        $query = Admin::with(['user' => function ($q) {
            $q->withCount(['posts', 'followers', 'following']);
        }]);

        // Filter by role
        if (isset($filters['role']) && $filters['role'] !== 'all') {
            $query->where('role', $filters['role']);
        }

        // Search
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';

        if ($sortField === 'name') {
            $query->join('users', 'admins.user_id', '=', 'users.id')
                ->orderBy('users.name', $sortDirection)
                ->select('admins.*');
        } else {
            $query->orderBy($sortField, $sortDirection);
        }

        $perPage = $filters['per_page'] ?? 20;

        return $query->paginate($perPage);
    }

    /**
     * Find admin by user ID
     */
    public function findByUserId(int $userId): ?Admin
    {
        return Admin::where('user_id', $userId)->first();
    }

    /**
     * Get super admin count
     */
    public function getSuperAdminCount(): int
    {
        return Admin::where('role', 'super_admin')->count();
    }

    /**
     * Get admins by permission
     */
    public function getByPermission(string $permission): Collection
    {
        return Admin::whereJsonContains('permissions', $permission)
            ->with('user')
            ->get();
    }

    /**
     * Get recently created admins
     */
    public function getRecentAdmins(int $limit = 10): Collection
    {
        return Admin::with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }
}

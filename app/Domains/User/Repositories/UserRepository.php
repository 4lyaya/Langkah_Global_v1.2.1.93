<?php

declare(strict_types=1);

namespace App\Domains\User\Repositories;

use App\Core\Abstracts\BaseRepository;
use App\Core\Contracts\UserRepositoryInterface;
use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected function model(): string
    {
        return User::class;
    }

    public function findByEmail(string $email): ?User
    {
        return $this->query()->where('email', $email)->first();
    }

    public function findByUsername(string $username): ?User
    {
        return $this->query()->where('username', $username)->first();
    }

    public function search(string $query, int $limit = 20): Collection
    {
        return $this->query()
            ->where(fn($q) => $q
                ->where('username', 'like', "%{$query}%")
                ->orWhere('name', 'like', "%{$query}%")
            )
            ->withCount(['posts', 'followers', 'following'])
            ->limit($limit)
            ->get();
    }

    public function paginateWithFilters(array $filters): LengthAwarePaginator
    {
        $q = $this->query()->withCount(['posts', 'followers', 'following'])->with('admin');

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(fn($q) => $q
                ->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
            );
        }

        if (isset($filters['role'])) {
            match($filters['role']) {
                'admin'       => $q->whereHas('admin'),
                'super_admin' => $q->whereHas('admin', fn($q) => $q->where('role', 'super_admin')),
                'user'        => $q->doesntHave('admin'),
                default       => null,
            };
        }

        return $q->latest()->paginate((int) ($filters['per_page'] ?? 20));
    }

    public function getFollowers(int $userId): Collection
    {
        return $this->findOrFail($userId)->followers()->withCount(['posts', 'followers'])->get();
    }

    public function getFollowing(int $userId): Collection
    {
        return $this->findOrFail($userId)->following()->withCount(['posts', 'followers'])->get();
    }
}

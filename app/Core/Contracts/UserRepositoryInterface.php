<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserRepositoryInterface extends RepositoryInterface
{
    public function findByEmail(string $email): ?User;
    public function findByUsername(string $username): ?User;
    public function search(string $query, int $limit = 20): Collection;
    public function paginateWithFilters(array $filters): LengthAwarePaginator;
    public function getFollowers(int $userId): Collection;
    public function getFollowing(int $userId): Collection;
}

<?php

declare(strict_types=1);

namespace App\Domains\User\Contracts;

use App\Domains\User\DTOs\UpdateProfileDTO;
use App\Domains\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserServiceInterface
{
    public function getUser(int $id): User;
    public function paginateUsers(array $filters): LengthAwarePaginator;
    public function updateProfile(User $user, UpdateProfileDTO $dto): User;
    public function follow(User $actor, User $target): void;
    public function unfollow(User $actor, User $target): void;
    public function search(string $query, int $limit): Collection;
}

<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Core\Contracts\UserRepositoryInterface;
use App\Domains\User\DTOs\SearchUserDTO;
use Illuminate\Support\Collection;

final class SearchUsersAction
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function execute(SearchUserDTO $dto): Collection
    {
        return $this->users->search($dto->query, $dto->limit);
    }
}

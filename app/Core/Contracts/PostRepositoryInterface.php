<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use App\Domains\Post\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PostRepositoryInterface extends RepositoryInterface
{
    public function getTimeline(int $userId, int $perPage = 10): LengthAwarePaginator;
    public function getByUser(int $userId, int $perPage = 12): LengthAwarePaginator;
    public function getTopByEngagement(int $limit = 10): Collection;
    public function paginateWithFilters(array $filters): LengthAwarePaginator;
}

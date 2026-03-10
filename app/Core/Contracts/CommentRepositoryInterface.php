<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use Illuminate\Support\Collection;

interface CommentRepositoryInterface extends RepositoryInterface
{
    public function getForPost(int $postId): Collection;
}

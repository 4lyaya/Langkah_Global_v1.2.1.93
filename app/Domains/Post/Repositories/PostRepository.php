<?php

declare(strict_types=1);

namespace App\Domains\Post\Repositories;

use App\Core\Abstracts\BaseRepository;
use App\Core\Contracts\PostRepositoryInterface;
use App\Domains\Post\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    protected function model(): string
    {
        return Post::class;
    }

    public function getTimeline(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        $followingIds = DB::table('follows')
            ->where('follower_id', $userId)
            ->pluck('following_id')
            ->push($userId);

        return $this->query()
            ->with(['user', 'likes'])
            ->withCount(['likes', 'comments'])
            ->where(fn($q) => $q
                ->whereIn('user_id', $followingIds)
                ->orWhere('is_public', true)
            )
            ->latest()
            ->paginate($perPage);
    }

    public function getByUser(int $userId, int $perPage = 12): LengthAwarePaginator
    {
        return $this->query()
            ->where('user_id', $userId)
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate($perPage);
    }

    public function getTopByEngagement(int $limit = 10): Collection
    {
        return $this->query()
            ->withCount(['likes', 'comments'])
            ->with('user')
            ->orderByRaw('(likes_count + comments_count) DESC')
            ->limit($limit)
            ->get();
    }

    public function paginateWithFilters(array $filters): LengthAwarePaginator
    {
        $q = $this->query()->with(['user'])->withCount(['likes', 'comments']);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(fn($q) => $q
                ->where('content', 'like', "%{$s}%")
                ->orWhereHas('user', fn($q) => $q
                    ->where('name', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%")
                )
            );
        }

        if (isset($filters['is_public'])) {
            $q->where('is_public', (bool) $filters['is_public']);
        }

        if (!empty($filters['from_date'])) {
            $q->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $q->whereDate('created_at', '<=', $filters['to_date']);
        }

        return $q->latest()->paginate((int) ($filters['per_page'] ?? 10));
    }
}

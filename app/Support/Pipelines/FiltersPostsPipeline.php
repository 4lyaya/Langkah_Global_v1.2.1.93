<?php

declare(strict_types=1);

namespace App\Support\Pipelines;

use Illuminate\Database\Eloquent\Builder;

/**
 * Pipeline stage for filtering posts.
 * Can be used with Laravel's Pipeline facade for composable query building.
 */
final class FiltersPostsPipeline
{
    public function __construct(
        private readonly array $filters,
    ) {}

    public function handle(Builder $query, \Closure $next): Builder
    {
        if (!empty($this->filters['search'])) {
            $s = $this->filters['search'];
            $query->where(fn($q) => $q
                ->where('content', 'like', "%{$s}%")
                ->orWhereHas('user', fn($q) => $q
                    ->where('name', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%")
                )
            );
        }

        if (isset($this->filters['is_public'])) {
            $query->where('is_public', (bool) $this->filters['is_public']);
        }

        if (!empty($this->filters['user_id'])) {
            $query->where('user_id', (int) $this->filters['user_id']);
        }

        if (!empty($this->filters['from_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['from_date']);
        }

        if (!empty($this->filters['to_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['to_date']);
        }

        return $next($query);
    }
}

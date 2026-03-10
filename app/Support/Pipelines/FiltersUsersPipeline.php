<?php

declare(strict_types=1);

namespace App\Support\Pipelines;

use Illuminate\Database\Eloquent\Builder;

final class FiltersUsersPipeline
{
    public function __construct(
        private readonly array $filters,
    ) {}

    public function handle(Builder $query, \Closure $next): Builder
    {
        if (!empty($this->filters['search'])) {
            $s = $this->filters['search'];
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
            );
        }

        if (isset($this->filters['is_private'])) {
            $query->where('is_private', (bool) $this->filters['is_private']);
        }

        if (!empty($this->filters['role'])) {
            if ($this->filters['role'] === 'admin') {
                $query->whereHas('admin');
            } elseif ($this->filters['role'] === 'super_admin') {
                $query->whereHas('admin', fn($q) => $q->where('role', 'super_admin'));
            } elseif ($this->filters['role'] === 'user') {
                $query->doesntHave('admin');
            }
        }

        return $next($query);
    }
}

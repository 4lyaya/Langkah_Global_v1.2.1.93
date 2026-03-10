<?php

declare(strict_types=1);

namespace App\Core\Abstracts;

use App\Core\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Abstract base implementing common CRUD via Eloquent.
 * Concrete repositories extend this and only override what they need.
 * SOLID — OCP: open for extension, closed for modification.
 */
abstract class BaseRepository implements RepositoryInterface
{
    abstract protected function model(): string;

    protected function query(): Builder
    {
        return $this->model()::query();
    }

    public function find(int $id): ?Model
    {
        return $this->query()->find($id);
    }

    public function findOrFail(int $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function all(): Collection
    {
        return $this->query()->get();
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->query()->latest()->paginate($perPage);
    }

    public function create(array $data): Model
    {
        return $this->query()->create($data);
    }

    public function update(int $id, array $data): Model
    {
        $model = $this->findOrFail($id);
        $model->update($data);
        return $model->fresh();
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findOrFail($id)->delete();
    }

    public function exists(int $id): bool
    {
        return $this->query()->where('id', $id)->exists();
    }

    public function count(): int
    {
        return $this->query()->count();
    }
}

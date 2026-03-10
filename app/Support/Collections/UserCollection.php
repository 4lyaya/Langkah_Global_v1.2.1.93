<?php

declare(strict_types=1);

namespace App\Support\Collections;

use Illuminate\Database\Eloquent\Collection;

/**
 * Custom Eloquent Collection for User models.
 * SOLID — OCP: add domain-specific collection methods without modifying base.
 */
final class UserCollection extends Collection
{
    public function admins(): self
    {
        return $this->filter(fn($u) => $u->isAdmin())->values();
    }

    public function superAdmins(): self
    {
        return $this->filter(fn($u) => $u->isSuperAdmin())->values();
    }

    public function withVerifiedEmails(): self
    {
        return $this->filter(fn($u) => $u->email_verified_at !== null)->values();
    }

    public function sortByFollowers(): self
    {
        return $this->sortByDesc(fn($u) => $u->followers_count ?? 0)->values();
    }

    public function toSelectOptions(): array
    {
        return $this->mapWithKeys(fn($u) => [$u->id => "{$u->name} (@{$u->username})"])->all();
    }
}

<?php

namespace App\Core\Contracts;

use App\Domains\User\Models\User;

interface ImpersonationServiceInterface
{
    public function startImpersonating(User $impersonator, User $targetUser): bool;
    public function stopImpersonating(): bool;
    public function isImpersonating(): bool;
    public function getOriginalUser(): ?User;
    public function getImpersonatedUser(): ?User;
    public function hasPermissionToImpersonate(User $user, User $targetUser): bool;
}

<?php

declare(strict_types=1);

namespace App\Domains\Impersonate\Contracts;

use App\Domains\User\Models\User;

interface ImpersonateServiceInterface
{
    public function start(User $impersonator, User $target): void;
    public function stop(): User;
    public function isImpersonating(): bool;
    public function getOriginalUser(): ?User;
}

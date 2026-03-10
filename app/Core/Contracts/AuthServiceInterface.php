<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use App\Domains\User\Models\User;

interface AuthServiceInterface
{
    public function attempt(array $credentials, bool $remember = false): bool;
    public function logout(): void;
    public function getCurrentUser(): ?User;
}

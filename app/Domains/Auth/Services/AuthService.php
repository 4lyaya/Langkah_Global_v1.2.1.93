<?php

declare(strict_types=1);

namespace App\Domains\Auth\Services;

use App\Domains\Auth\Actions\LoginAction;
use App\Domains\Auth\Actions\LogoutAction;
use App\Domains\Auth\DTOs\LoginDTO;
use App\Domains\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class AuthService
{
    public function __construct(
        private readonly LoginAction  $login,
        private readonly LogoutAction $logout,
    ) {}

    public function login(LoginDTO $dto): bool
    {
        return $this->login->execute($dto);
    }

    public function logout(Request $request): void
    {
        $this->logout->execute($request);
    }

    public function getCurrentUser(): ?User
    {
        return Auth::user();
    }

    public function isAuthenticated(): bool
    {
        return Auth::check();
    }
}

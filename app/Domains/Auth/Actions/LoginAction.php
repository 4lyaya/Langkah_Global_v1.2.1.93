<?php

declare(strict_types=1);

namespace App\Domains\Auth\Actions;

use App\Core\Exceptions\AuthException;
use App\Domains\Auth\DTOs\LoginDTO;
use Illuminate\Support\Facades\Auth;

final class LoginAction
{
    public function execute(LoginDTO $dto): bool
    {
        $credentials = $dto->toCredentials();

        if (!Auth::attempt($credentials, $dto->remember)) {
            throw AuthException::invalidCredentials();
        }

        session()->regenerate();
        return true;
    }
}

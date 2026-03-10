<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class AuthException extends DomainException
{
    public static function invalidCredentials(): self { return new self('Invalid credentials provided.', 401); }
    public static function accountSuspended(): self   { return new self('Your account has been suspended.', 403); }
    public static function emailNotVerified(): self   { return new self('Please verify your email address.', 403); }
    public static function tokenExpired(): self       { return new self('Session expired. Please log in again.', 401); }
}

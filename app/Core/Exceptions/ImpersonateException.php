<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class ImpersonateException extends DomainException
{
    public static function noPermission(): self          { return new self('You do not have permission to impersonate this user.', 403); }
    public static function alreadyImpersonating(): self  { return new self('Already impersonating a user. Stop current impersonation first.', 400); }
    public static function cannotImpersonateSelf(): self { return new self('You cannot impersonate yourself.', 400); }
    public static function notImpersonating(): self      { return new self('Not currently impersonating any user.', 400); }
    public static function originalUserNotFound(): self  { return new self('Original user account not found.', 500); }
}

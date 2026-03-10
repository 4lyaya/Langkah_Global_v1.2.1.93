<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class UserException extends DomainException
{
    public static function notFound(): self           { return new self('User not found.', 404); }
    public static function cannotFollowSelf(): self   { return new self('You cannot follow yourself.', 400); }
    public static function alreadyFollowing(): self   { return new self('You are already following this user.', 400); }
    public static function notFollowing(): self       { return new self('You are not following this user.', 400); }
    public static function profilePrivate(): self     { return new self('This profile is private.', 403); }
}

<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

final class AdminException extends DomainException
{
    public static function notFound(): self                  { return new self('Admin not found.', 404); }
    public static function alreadyAdmin(): self              { return new self('User is already an admin.', 400); }
    public static function cannotDeleteOnlySuperAdmin(): self { return new self('Cannot delete the only super admin.', 400); }
    public static function cannotDemoteOnlySuperAdmin(): self { return new self('Cannot demote the only super admin.', 400); }
    public static function cannotModifyOwnRecord(): self     { return new self('You cannot modify your own admin account.', 400); }
    public static function cannotDeleteOwnRecord(): self     { return new self('You cannot delete your own admin account.', 400); }
    public static function invalidPermissions(): self        { return new self('Invalid permissions provided.', 400); }
}

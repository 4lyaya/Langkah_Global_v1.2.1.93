<?php

declare(strict_types=1);

namespace App\Core\Enums;

enum PermissionEnum: string
{
    case ManagePosts      = 'manage_posts';
    case ManageComments   = 'manage_comments';
    case ManageUsers      = 'manage_users';
    case ManageAdmins     = 'manage_admins';
    case ManageSettings   = 'manage_settings';
    case ViewAnalytics    = 'view_analytics';
    case ImpersonateUsers = 'impersonate_users';
    case ManageReports    = 'manage_reports';

    public function label(): string
    {
        return match($this) {
            self::ManagePosts      => 'Manage Posts',
            self::ManageComments   => 'Manage Comments',
            self::ManageUsers      => 'Manage Users',
            self::ManageAdmins     => 'Manage Admins',
            self::ManageSettings   => 'Manage Settings',
            self::ViewAnalytics    => 'View Analytics',
            self::ImpersonateUsers => 'Impersonate Users',
            self::ManageReports    => 'Manage Reports',
        };
    }

    /** @return self[] */
    public static function defaultFor(RoleEnum $role): array
    {
        return match($role) {
            RoleEnum::Admin => [
                self::ManagePosts, self::ManageComments,
                self::ViewAnalytics, self::ManageReports,
            ],
            RoleEnum::SuperAdmin => self::cases(),
        };
    }
}

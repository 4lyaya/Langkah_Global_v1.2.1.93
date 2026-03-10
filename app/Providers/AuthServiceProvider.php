<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domains\Admin\Models\Admin;
use App\Domains\Comment\Models\Comment;
use App\Domains\Comment\Policies\CommentPolicy;
use App\Domains\Notification\Models\Notification;
use App\Domains\Post\Models\Post;
use App\Domains\Post\Policies\PostPolicy;
use App\Domains\Setting\Models\Setting;
use App\Domains\User\Models\User;
use App\Domains\User\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

final class AuthServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    protected $policies = [
        Post::class    => PostPolicy::class,
        Comment::class => CommentPolicy::class,
        User::class    => UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        /**
         * Super Admin "Grant All" — bypass every Gate check.
         * SOLID — OCP: extend permissions without modifying individual policies.
         */
        Gate::before(fn(?User $user) => $user?->isSuperAdmin() ? true : null);

        // Named gates for admin panel
        Gate::define('access-admin',         fn(User $u) => $u->isAdmin());
        Gate::define('access-super-admin',   fn(User $u) => $u->isSuperAdmin());
        Gate::define('manage-settings',      fn(User $u) => $u->hasPermission('manage_settings'));
        Gate::define('view-analytics',       fn(User $u) => $u->hasPermission('view_analytics'));
        Gate::define('manage-users',         fn(User $u) => $u->hasPermission('manage_users'));
        Gate::define('manage-posts',         fn(User $u) => $u->hasPermission('manage_posts'));
        Gate::define('manage-admins',        fn(User $u) => $u->hasPermission('manage_admins'));
        Gate::define('impersonate-users',    fn(User $u) => $u->hasPermission('impersonate_users'));
        Gate::define('manage-reports',       fn(User $u) => $u->hasPermission('manage_reports'));

        // Notification gate
        Gate::define('delete-notification', fn(User $u, Notification $n) => $n->user_id === $u->id);
    }
}

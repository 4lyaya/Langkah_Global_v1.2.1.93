<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domains\Admin\Models\Admin;
use App\Domains\Admin\Observers\AdminObserver;
use App\Domains\Comment\Models\Comment;
use App\Domains\Comment\Observers\CommentObserver;
use App\Domains\Notification\Models\Notification;
use App\Domains\Notification\Observers\NotificationObserver;
use App\Domains\Post\Models\Post;
use App\Domains\Post\Observers\PostObserver;
use App\Domains\User\Models\User;
use App\Domains\User\Observers\UserObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->enforceProductionSettings();
        $this->registerObservers();
        $this->registerBladeDirectives();
    }

    private function enforceProductionSettings(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            Model::preventLazyLoading();
        }
    }

    private function registerObservers(): void
    {
        Post::observe(PostObserver::class);
        Comment::observe(CommentObserver::class);
        User::observe(UserObserver::class);
        Admin::observe(AdminObserver::class);
        Notification::observe(NotificationObserver::class);
    }

    private function registerBladeDirectives(): void
    {
        Blade::directive('datetime',     fn($e) => "<?php echo ($e)?->format('d M Y, H:i') ?? '-'; ?>");
        Blade::directive('relativeTime', fn($e) => "<?php echo ($e)?->diffForHumans() ?? '-'; ?>");
        Blade::directive('compact',      fn($e) => "<?php echo \\App\\Support\\Helpers\\NumberHelper::compact((int)($e)); ?>");
        Blade::directive('excerpt',      fn($e) => "<?php echo \\App\\Support\\Helpers\\StringHelper::excerpt($e); ?>");

        // Admin permission directives — super admin always passes
        Blade::if('adminCan', fn(string $p)
            => auth()->check() && auth()->user()->hasPermission($p));

        Blade::if('adminCanAny', fn(array $p)
            => auth()->check() && auth()->user()->hasAnyPermission($p));

        Blade::if('adminCanAll', fn(array $p)
            => auth()->check() && auth()->user()->hasAllPermissions($p));

        Blade::if('superAdmin',
            fn() => auth()->check() && auth()->user()->isSuperAdmin());

        Blade::if('admin',
            fn() => auth()->check() && auth()->user()->isAdmin());

        Blade::if('impersonating',
            fn() => session()->has(\App\Domains\Impersonate\DTOs\ImpersonateDTO::sessionKey()));
    }
}

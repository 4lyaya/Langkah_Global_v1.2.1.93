<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Core Contracts
use App\Core\Contracts\UserRepositoryInterface;
use App\Core\Contracts\PostRepositoryInterface;
use App\Core\Contracts\AdminRepositoryInterface;
use App\Core\Contracts\CommentRepositoryInterface;
use App\Core\Contracts\SettingRepositoryInterface;
use App\Core\Contracts\NotificationRepositoryInterface;
use App\Core\Contracts\MediaServiceInterface;
use App\Core\Contracts\AuthServiceInterface;

// Domain Contracts
use App\Domains\User\Contracts\UserServiceInterface;
use App\Domains\Post\Contracts\PostServiceInterface;
use App\Domains\Admin\Contracts\AdminServiceInterface;
use App\Domains\Setting\Contracts\SettingServiceInterface;
use App\Domains\Notification\Contracts\NotificationServiceInterface;
use App\Domains\Impersonate\Contracts\ImpersonateServiceInterface;
use App\Domains\Media\Contracts\MediaServiceInterface as DomainMediaServiceInterface;

// Repositories
use App\Domains\User\Repositories\UserRepository;
use App\Domains\Post\Repositories\PostRepository;
use App\Domains\Admin\Repositories\AdminRepository;
use App\Domains\Comment\Repositories\CommentRepository;
use App\Domains\Setting\Repositories\SettingRepository;
use App\Domains\Notification\Repositories\NotificationRepository;

// Services
use App\Domains\User\Services\UserService;
use App\Domains\Post\Services\PostService;
use App\Domains\Admin\Services\AdminService;
use App\Domains\Setting\Services\SettingService;
use App\Domains\Notification\Services\NotificationService;
use App\Domains\Impersonate\Services\ImpersonateService;
use App\Domains\Media\Services\MediaService;
use App\Domains\Auth\Services\AuthService;

/**
 * Binds ALL interfaces to their concrete implementations.
 * SOLID — DIP: high-level modules depend on abstractions, not concretions.
 */
final class DomainServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        // Repository bindings
        UserRepositoryInterface::class         => UserRepository::class,
        PostRepositoryInterface::class         => PostRepository::class,
        AdminRepositoryInterface::class        => AdminRepository::class,
        CommentRepositoryInterface::class      => CommentRepository::class,
        SettingRepositoryInterface::class      => SettingRepository::class,
        NotificationRepositoryInterface::class => NotificationRepository::class,

        // Media
        MediaServiceInterface::class           => MediaService::class,
        DomainMediaServiceInterface::class     => MediaService::class,
        \App\Core\Contracts\MediaServiceInterface::class => MediaService::class,
    ];

    /** Singletons — shared state (settings are cached) */
    public array $singletons = [
        SettingService::class => SettingService::class,
    ];

    public function register(): void
    {
        // Service bindings — these use constructor injection resolved by container
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(PostServiceInterface::class, PostService::class);
        $this->app->bind(AdminServiceInterface::class, AdminService::class);
        $this->app->bind(SettingServiceInterface::class, SettingService::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
        $this->app->bind(ImpersonateServiceInterface::class, ImpersonateService::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(DomainMediaServiceInterface::class, MediaService::class);
    }

    public function boot(): void {}
}

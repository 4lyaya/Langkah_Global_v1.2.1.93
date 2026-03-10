<?php

declare(strict_types=1);

namespace App\Domains\Setting\Services;

use App\Core\Contracts\SettingRepositoryInterface;
use App\Domains\Setting\Contracts\SettingServiceInterface;

final class SettingService implements SettingServiceInterface
{
    public function __construct(
        private readonly SettingRepositoryInterface $settings,
    ) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settings->get($key, $default);
    }

    public function set(string $key, mixed $value): void
    {
        $this->settings->set($key, $value);
    }

    public function bulkUpdate(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $this->settings->set($key, $value);
        }
    }

    public function all(): array
    {
        return $this->settings->all();
    }

    public function supportedLanguages(): array
    {
        return $this->settings->get('supported_languages', ['en', 'id', 'zh']);
    }

    public function defaultLanguage(): string
    {
        return $this->settings->get('default_language', 'en');
    }

    public function appName(): string
    {
        return $this->settings->get('app_name', config('app.name'));
    }

    public function maintenanceMode(): bool
    {
        return (bool) $this->settings->get('maintenance_mode', false);
    }

    public function maxPostLength(): int
    {
        return (int) $this->settings->get('max_post_length', 500);
    }

    public function allowRegistration(): bool
    {
        return (bool) $this->settings->get('allow_registration', true);
    }
}

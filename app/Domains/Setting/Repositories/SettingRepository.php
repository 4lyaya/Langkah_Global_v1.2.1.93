<?php

declare(strict_types=1);

namespace App\Domains\Setting\Repositories;

use App\Core\Contracts\SettingRepositoryInterface;
use App\Domains\Setting\Models\Setting;
use Illuminate\Support\Facades\Cache;

final class SettingRepository implements SettingRepositoryInterface
{
    private const CACHE_KEY = 'app_settings';
    private const CACHE_TTL = 3600;

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();
        return $settings[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $type = match(true) {
            is_bool($value)  => 'boolean',
            is_int($value)   => 'integer',
            is_array($value) => 'array',
            default          => 'string',
        };

        $stored = is_array($value) ? json_encode($value) : (string) $value;

        Setting::updateOrCreate(['key' => $key], ['value' => $stored, 'type' => $type]);
        Cache::forget(self::CACHE_KEY);
    }

    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Setting::all()
                ->mapWithKeys(fn($s) => [$s->key => $s->getCastedValue()])
                ->all();
        });
    }
}

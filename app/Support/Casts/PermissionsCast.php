<?php

declare(strict_types=1);

namespace App\Support\Casts;

use App\Core\Enums\PermissionEnum;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Custom Eloquent cast: stores array of PermissionEnum values as JSON.
 */
final class PermissionsCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): array
    {
        if (is_null($value)) return [];
        $decoded = is_string($value) ? json_decode($value, true) : $value;
        return is_array($decoded) ? $decoded : [];
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        $permissions = is_array($value) ? $value : [];
        $valid = array_column(PermissionEnum::cases(), 'value');
        $filtered = array_values(array_filter($permissions, fn($p) => in_array($p, $valid, true)));
        return json_encode($filtered);
    }
}

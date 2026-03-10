<?php

declare(strict_types=1);

namespace App\Support\Helpers;

use Carbon\Carbon;

final class DateHelper
{
    public static function humanDiff(?Carbon $date): string
    {
        return $date?->diffForHumans() ?? '-';
    }

    public static function formatted(?Carbon $date, string $format = 'd M Y, H:i'): string
    {
        return $date?->format($format) ?? '-';
    }

    public static function toIso(?Carbon $date): ?string
    {
        return $date?->toIso8601String();
    }

    public static function isToday(?Carbon $date): bool
    {
        return $date?->isToday() ?? false;
    }

    public static function ageFromBirthdate(?Carbon $date): ?int
    {
        return $date?->age;
    }
}

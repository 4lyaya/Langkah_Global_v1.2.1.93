<?php

declare(strict_types=1);

namespace App\Support\Helpers;

final class NumberHelper
{
    public static function compact(int $number): string
    {
        return match(true) {
            $number >= 1_000_000 => round($number / 1_000_000, 1) . 'M',
            $number >= 1_000     => round($number / 1_000, 1) . 'K',
            default              => (string) $number,
        };
    }

    public static function percentage(int $part, int $total): float
    {
        if ($total === 0) return 0.0;
        return round(($part / $total) * 100, 2);
    }

    public static function fileSizeHuman(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

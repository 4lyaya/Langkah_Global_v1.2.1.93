<?php

declare(strict_types=1);

namespace App\Support\Macros;

use Illuminate\Support\Collection;

final class CollectionMacros
{
    public static function register(): void
    {
        Collection::macro('compactNumbers', function () {
            return $this->map(fn($v) => is_int($v)
                ? \App\Support\Helpers\NumberHelper::compact($v) : $v
            );
        });

        Collection::macro('toSelectOptions', function (string $valueKey = 'id', string $labelKey = 'name') {
            return $this->mapWithKeys(fn($item) => [$item[$valueKey] => $item[$labelKey]]);
        });

        Collection::macro('groupByDate', function (string $dateColumn = 'created_at', string $format = 'Y-m-d') {
            return $this->groupBy(fn($item) => $item[$dateColumn]?->format($format));
        });
    }
}

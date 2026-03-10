<?php

declare(strict_types=1);

namespace App\Support\Macros;

use Illuminate\Http\Request;

final class RequestMacros
{
    public static function register(): void
    {
        Request::macro('isAjaxOrApi', function () {
            /** @var Request $this */
            return $this->ajax() || $this->expectsJson() || $this->is('api/*');
        });

        Request::macro('safeSearch', function () {
            /** @var Request $this */
            $query = $this->input('query', $this->input('search', ''));
            return trim(strip_tags((string) $query));
        });
    }
}

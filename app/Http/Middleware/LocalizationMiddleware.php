<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Domains\Setting\Services\SettingService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

final class LocalizationMiddleware
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    public function handle(Request $request, Closure $next)
    {
        $supported = $this->settings->supportedLanguages();

        if (Session::has('locale') && in_array(Session::get('locale'), $supported, true)) {
            App::setLocale(Session::get('locale'));
        } else {
            $browser = substr((string) $request->server('HTTP_ACCEPT_LANGUAGE'), 0, 2);
            $locale  = in_array($browser, $supported, true)
                ? $browser
                : $this->settings->defaultLanguage();

            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        return $next($request);
    }
}

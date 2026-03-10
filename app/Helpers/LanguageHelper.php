<?php

declare(strict_types=1);

if (!function_exists('getSupportedLanguages')) {
    function getSupportedLanguages(): array
    {
        return config('app.supported_languages', ['en', 'id', 'zh']);
    }
}

if (!function_exists('getLanguageName')) {
    function getLanguageName(string $code): string
    {
        return match($code) {
            'en'    => 'English',
            'id'    => 'Indonesia',
            'zh'    => '中文',
            default => strtoupper($code),
        };
    }
}

if (!function_exists('getLanguageFlag')) {
    function getLanguageFlag(string $code): string
    {
        return match($code) {
            'en'    => '🇺🇸',
            'id'    => '🇮🇩',
            'zh'    => '🇨🇳',
            default => '🌐',
        };
    }
}

if (!function_exists('getLanguageNativeName')) {
    function getLanguageNativeName(string $code): string
    {
        return match($code) {
            'en'    => 'English',
            'id'    => 'Bahasa Indonesia',
            'zh'    => '中文 (普通话)',
            default => strtoupper($code),
        };
    }
}

if (!function_exists('isCurrentLanguage')) {
    function isCurrentLanguage(string $code): bool
    {
        return app()->getLocale() === $code;
    }
}

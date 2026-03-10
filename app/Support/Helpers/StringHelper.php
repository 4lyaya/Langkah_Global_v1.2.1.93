<?php

declare(strict_types=1);

namespace App\Support\Helpers;

final class StringHelper
{
    public static function slugify(string $text): string
    {
        return \Illuminate\Support\Str::slug($text);
    }

    public static function excerpt(string $text, int $limit = 150): string
    {
        return \Illuminate\Support\Str::limit(strip_tags($text), $limit);
    }

    public static function mentionsFromText(string $text): array
    {
        preg_match_all('/@([a-zA-Z0-9_]+)/', $text, $matches);
        return array_unique($matches[1] ?? []);
    }

    public static function hashtagsFromText(string $text): array
    {
        preg_match_all('/#([a-zA-Z0-9_]+)/', $text, $matches);
        return array_unique($matches[1] ?? []);
    }

    public static function linkifyMentions(string $text): string
    {
        return preg_replace(
            '/@([a-zA-Z0-9_]+)/',
            '<a href="/profile/@$1" class="mention">@$1</a>',
            $text
        );
    }

    public static function sanitize(string $text): string
    {
        return htmlspecialchars(strip_tags($text), ENT_QUOTES, 'UTF-8');
    }
}

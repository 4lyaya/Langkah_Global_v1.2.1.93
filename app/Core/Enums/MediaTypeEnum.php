<?php

declare(strict_types=1);

namespace App\Core\Enums;

enum MediaTypeEnum: string
{
    case Image = 'image';
    case Video = 'video';
    case Document = 'document';

    public function allowedMimes(): array
    {
        return match($this) {
            self::Image    => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            self::Video    => ['video/mp4', 'video/mpeg', 'video/quicktime'],
            self::Document => ['application/pdf', 'application/msword'],
        };
    }

    public function maxSizeKb(): int
    {
        return match($this) {
            self::Image    => 2048,
            self::Video    => 51200,
            self::Document => 10240,
        };
    }
}

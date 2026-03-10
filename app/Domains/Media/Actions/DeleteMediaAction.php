<?php

declare(strict_types=1);

namespace App\Domains\Media\Actions;

use App\Domains\Media\Contracts\MediaServiceInterface;

final class DeleteMediaAction
{
    public function __construct(
        private readonly MediaServiceInterface $media,
    ) {}

    public function execute(?string $path, string $disk = 'public'): bool
    {
        if (!$path) return false;
        return $this->media->delete($path, $disk);
    }
}

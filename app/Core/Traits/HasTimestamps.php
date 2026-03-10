<?php

declare(strict_types=1);

namespace App\Core\Traits;

use Carbon\Carbon;

trait HasTimestamps
{
    public function getFormattedCreatedAt(): string
    {
        return $this->created_at?->format('d M Y, H:i') ?? '-';
    }

    public function getRelativeCreatedAt(): string
    {
        return $this->created_at?->diffForHumans() ?? '-';
    }
}

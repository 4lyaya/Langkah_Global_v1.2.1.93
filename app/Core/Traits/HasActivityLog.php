<?php

declare(strict_types=1);

namespace App\Core\Traits;

use Illuminate\Support\Facades\Log;

trait HasActivityLog
{
    public static function bootHasActivityLog(): void
    {
        static::created(fn($m) => Log::info(class_basename($m) . " created", ['id' => $m->id]));
        static::updated(fn($m) => Log::info(class_basename($m) . " updated", ['id' => $m->id, 'changes' => $m->getDirty()]));
        static::deleted(fn($m) => Log::info(class_basename($m) . " deleted", ['id' => $m->id]));
    }
}

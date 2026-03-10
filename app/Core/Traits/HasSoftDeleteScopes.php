<?php

declare(strict_types=1);

namespace App\Core\Traits;

trait HasSoftDeleteScopes
{
    public function scopeOnlyTrashed($query)
    {
        return $query->onlyTrashed();
    }

    public function scopeWithTrashed($query)
    {
        return $query->withTrashed();
    }
}

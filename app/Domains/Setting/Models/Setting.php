<?php

declare(strict_types=1);

namespace App\Domains\Setting\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    protected $casts = ['value' => 'string'];

    public function getCastedValue(): mixed
    {
        return match($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->value,
            'array'   => json_decode($this->value, true),
            default   => $this->value,
        };
    }
}

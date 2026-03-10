<?php

declare(strict_types=1);

namespace App\Domains\Setting\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'key'        => $this->key,
            'value'      => $this->getCastedValue(),
            'type'       => $this->type,
            'updated_at' => $this->updated_at?->toDateString(),
        ];
    }
}

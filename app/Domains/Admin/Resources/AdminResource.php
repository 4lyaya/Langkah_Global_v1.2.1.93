<?php

declare(strict_types=1);

namespace App\Domains\Admin\Resources;

use App\Domains\User\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'role'             => $this->role,
            'role_label'       => $this->getRole()->label(),
            'permissions'      => $this->permissions,
            'permissions_label'=> $this->permissions_label,
            'user'             => new UserResource($this->whenLoaded('user')),
            'created_at'       => $this->created_at?->toDateString(),
        ];
    }
}

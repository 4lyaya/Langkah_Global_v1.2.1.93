<?php

declare(strict_types=1);

namespace App\Domains\Post\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

final class PostCollection extends ResourceCollection
{
    public string $collects = PostResource::class;

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'total'        => $this->total(),
                'per_page'     => $this->perPage(),
                'current_page' => $this->currentPage(),
                'last_page'    => $this->lastPage(),
                'has_more'     => $this->hasMorePages(),
                'next_url'     => $this->nextPageUrl(),
            ],
        ];
    }
}

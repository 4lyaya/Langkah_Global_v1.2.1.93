<?php

declare(strict_types=1);

namespace App\Domains\Media\Contracts;

use App\Domains\Media\DTOs\UploadMediaDTO;

interface MediaServiceInterface
{
    public function upload(UploadMediaDTO $dto): string;
    public function delete(string $path, string $disk = 'public'): bool;
    public function url(string $path, string $disk = 'public'): string;
}

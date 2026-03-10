<?php

declare(strict_types=1);

namespace App\Domains\Media\DTOs;

use App\Core\Enums\MediaTypeEnum;
use Illuminate\Http\UploadedFile;

final readonly class UploadMediaDTO
{
    public function __construct(
        public UploadedFile $file,
        public MediaTypeEnum $type,
        public string       $directory,
        public string       $disk = 'public',
    ) {}
}

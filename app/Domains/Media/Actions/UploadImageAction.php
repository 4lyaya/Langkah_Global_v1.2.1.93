<?php

declare(strict_types=1);

namespace App\Domains\Media\Actions;

use App\Core\Enums\MediaTypeEnum;
use App\Domains\Media\Contracts\MediaServiceInterface;
use App\Domains\Media\DTOs\UploadMediaDTO;
use Illuminate\Http\UploadedFile;

final class UploadImageAction
{
    public function __construct(
        private readonly MediaServiceInterface $media,
    ) {}

    public function execute(UploadedFile $file, string $directory): string
    {
        return $this->media->upload(new UploadMediaDTO(
            file:      $file,
            type:      MediaTypeEnum::Image,
            directory: $directory,
        ));
    }
}

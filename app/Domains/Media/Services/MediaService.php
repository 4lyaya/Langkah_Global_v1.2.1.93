<?php

declare(strict_types=1);

namespace App\Domains\Media\Services;

use App\Core\Exceptions\MediaException;
use App\Domains\Media\Contracts\MediaServiceInterface;
use App\Domains\Media\DTOs\UploadMediaDTO;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Centralizes ALL file storage operations.
 * SRP: this class handles ONLY media concerns.
 */
final class MediaService implements MediaServiceInterface
{
    public function upload(UploadMediaDTO $dto): string
    {
        try {
            $ext      = $dto->file->getClientOriginalExtension();
            $filename = time() . '_' . Str::random(10) . '.' . $ext;
            $path     = $dto->file->storeAs($dto->directory, $filename, $dto->disk);

            if (!$path) throw MediaException::uploadFailed();

            return $path;
        } catch (\Throwable $e) {
            throw MediaException::uploadFailed();
        }
    }

    public function delete(string $path, string $disk = 'public'): bool
    {
        if (!$path || !Storage::disk($disk)->exists($path)) return false;
        return Storage::disk($disk)->delete($path);
    }

    public function url(string $path, string $disk = 'public'): string
    {
        return Storage::disk($disk)->url($path);
    }

    public function uploadImage(mixed $file, string $directory = 'uploads'): string
    {
        $dto = new UploadMediaDTO(
            file:      $file,
            type:      \App\Core\Enums\MediaTypeEnum::Image,
            directory: $directory,
        );
        return $this->upload($dto);
    }
}

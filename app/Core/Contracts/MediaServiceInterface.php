<?php

declare(strict_types=1);

namespace App\Core\Contracts;

use Illuminate\Http\UploadedFile;

interface MediaServiceInterface
{
    public function store(UploadedFile $file, string $disk, string $directory): string;
    public function delete(string $path, string $disk): bool;
    public function getUrl(string $path, string $disk): string;
}

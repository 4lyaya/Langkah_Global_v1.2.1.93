<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Domains\Media\Actions\DeleteMediaAction;
use App\Domains\Media\Actions\UploadImageAction;
use App\Domains\User\Models\User;
use Illuminate\Http\UploadedFile;

final class UploadProfilePhotoAction
{
    public function __construct(
        private readonly UploadImageAction  $upload,
        private readonly DeleteMediaAction  $delete,
    ) {}

    public function execute(User $user, UploadedFile $file): string
    {
        $this->delete->execute($user->profile_photo);
        $path = $this->upload->execute($file, 'profile_photos');
        $user->update(['profile_photo' => $path]);
        return $path;
    }
}

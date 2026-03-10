<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Core\Contracts\UserRepositoryInterface;
use App\Domains\User\DTOs\UpdateProfileDTO;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Storage;

final class UpdateProfileAction
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function execute(User $user, UpdateProfileDTO $dto): User
    {
        $data = [
            'name'      => $dto->name,
            'username'  => $dto->username,
            'email'     => $dto->email,
            'language'  => $dto->language,
            'phone'     => $dto->phone,
            'birthdate' => $dto->birthdate,
            'bio'       => $dto->bio,
            'website'   => $dto->website,
            'is_private'=> $dto->isPrivate,
            'dark_mode' => $dto->darkMode,
        ];

        if ($dto->profilePhoto !== null) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $data['profile_photo'] = $dto->profilePhoto;
        }

        return $this->users->update($user->id, $data);
    }
}

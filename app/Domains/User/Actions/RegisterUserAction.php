<?php

declare(strict_types=1);

namespace App\Domains\User\Actions;

use App\Core\Contracts\UserRepositoryInterface;
use App\Domains\User\DTOs\RegisterUserDTO;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Hash;

final class RegisterUserAction
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function execute(RegisterUserDTO $dto): User
    {
        return $this->users->create([
            'name'          => $dto->name,
            'username'      => $dto->username,
            'email'         => $dto->email,
            'password'      => Hash::make($dto->password),
            'phone'         => $dto->phone,
            'birthdate'     => $dto->birthdate,
            'profile_photo' => $dto->profilePhoto,
        ]);
    }
}

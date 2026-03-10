<?php

declare(strict_types=1);

namespace App\Domains\User\Services;

use App\Core\Contracts\UserRepositoryInterface;
use App\Core\Exceptions\UserException;
use App\Domains\User\Actions\FollowUserAction;
use App\Domains\User\Actions\SearchUsersAction;
use App\Domains\User\Actions\UnfollowUserAction;
use App\Domains\User\Actions\UpdateProfileAction;
use App\Domains\User\Contracts\UserServiceInterface;
use App\Domains\User\DTOs\SearchUserDTO;
use App\Domains\User\DTOs\UpdateProfileDTO;
use App\Domains\User\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

final class UserService implements UserServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly UpdateProfileAction     $updateProfile,
        private readonly FollowUserAction        $follow,
        private readonly UnfollowUserAction      $unfollow,
        private readonly SearchUsersAction       $search,
    ) {}

    public function getUser(int $id): User
    {
        return $this->users->findOrFail($id);
    }

    public function paginateUsers(array $filters): LengthAwarePaginator
    {
        return $this->users->paginateWithFilters($filters);
    }

    public function updateProfile(User $user, UpdateProfileDTO $dto): User
    {
        return $this->updateProfile->execute($user, $dto);
    }

    public function follow(User $actor, User $target): void
    {
        $this->follow->execute($actor, $target);
    }

    public function unfollow(User $actor, User $target): void
    {
        $this->unfollow->execute($actor, $target);
    }

    public function search(string $query, int $limit = 20): Collection
    {
        return $this->search->execute(new SearchUserDTO(query: $query, limit: $limit));
    }

    public function storeProfilePhoto(UploadedFile $file): string
    {
        $ext      = $file->getClientOriginalExtension();
        $filename = time() . '_' . uniqid() . '.' . $ext;
        return $file->storeAs('profile_photos', $filename, 'public');
    }

    public function deleteAccount(User $user): void
    {
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }
        $user->delete();
    }
}

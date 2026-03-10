<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domains\User\Resources\UserCollection;
use App\Domains\User\Resources\UserProfileResource;
use App\Domains\User\Resources\UserResource;
use App\Domains\User\Services\UserService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserApiController extends Controller
{
    public function __construct(
        private readonly UserService $users,
    ) {}

    public function index(Request $request): UserCollection
    {
        $this->middleware('admin');
        $paginated = $this->users->paginateUsers($request->all());
        return new UserCollection($paginated);
    }

    public function show(int $id): UserProfileResource
    {
        $user = $this->users->getUser($id);
        $user->loadCount(['posts', 'followers', 'following']);
        return new UserProfileResource($user);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate(['query' => 'required|string|min:2|max:50']);

        $results = $this->users->search(
            query: $request->string('query')->trim()->value(),
            limit: (int) $request->input('limit', 20),
        );

        return response()->json([
            'success' => true,
            'data'    => UserResource::collection($results),
            'count'   => $results->count(),
        ]);
    }

    public function me(Request $request): UserProfileResource
    {
        $user = $request->user();
        $user->loadCount(['posts', 'followers', 'following']);
        return new UserProfileResource($user);
    }
}

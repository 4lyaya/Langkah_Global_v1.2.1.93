<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\User\Resources\UserResource;
use App\Domains\User\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserSearchController extends Controller
{
    public function __construct(
        private readonly UserService $users,
    ) {}

    public function index()
    {
        return view('search.index');
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate(['query' => 'required|string|min:2|max:50']);

        $results = $this->users->search(
            query: $request->string('query')->trim()->value(),
            limit: (int) $request->input('limit', 20),
        )->reject(fn($u) => $u->id === auth()->id());

        return response()->json([
            'success' => true,
            'users'   => UserResource::collection($results),
            'count'   => $results->count(),
        ]);
    }
}

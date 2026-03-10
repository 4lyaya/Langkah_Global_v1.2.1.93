<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domains\Notification\Resources\NotificationResource;
use App\Domains\Notification\Services\NotificationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class NotificationApiController extends Controller
{
    public function __construct(
        private readonly NotificationService $notifications,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $items = auth()->user()->customNotifications()->latest()->paginate(20);
        return response()->json([
            'data'         => NotificationResource::collection($items),
            'unread_count' => auth()->user()->unreadNotificationsCount(),
        ]);
    }

    public function markAllRead(): JsonResponse
    {
        $this->notifications->markAllRead(auth()->user());
        return response()->json(['success' => true]);
    }

    public function clear(): JsonResponse
    {
        $this->notifications->clearAll(auth()->user());
        return response()->json(['success' => true, 'message' => 'All notifications cleared.']);
    }
}

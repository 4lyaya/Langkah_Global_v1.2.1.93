<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Notification\Models\Notification;
use App\Domains\Notification\Resources\NotificationResource;
use App\Domains\Notification\Services\NotificationService;

final class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notifications,
    ) {}

    public function index()
    {
        $items = auth()->user()->customNotifications()->latest()->paginate(20);
        $this->notifications->markAllRead(auth()->user());
        return view('notifications.index', ['notifications' => $items]);
    }

    public function markAllAsRead()
    {
        $this->notifications->markAllRead(auth()->user());
        return response()->json(['success' => true]);
    }

    public function destroy(Notification $notification)
    {
        $this->authorize('delete', $notification);
        $notification->delete();
        return back()->with('success', 'Notification deleted.');
    }

    public function clearAll()
    {
        $this->notifications->clearAll(auth()->user());
        return back()->with('success', 'All notifications cleared.');
    }
}

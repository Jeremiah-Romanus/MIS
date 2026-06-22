<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard.notifications.index', [
            'notifications' => $this->notificationSource($request)->latest()->paginate(12),
        ]);
    }

    public function dropdownData(Request $request): JsonResponse
    {
        $source = $this->notificationSource($request);
        $notifications = $source->latest()->limit(6)->get();
        $unreadCount = (clone $source)->whereNull('read_at')->count();

        return response()->json([
            'unreadCount' => $unreadCount,
            'viewAllUrl' => route('dashboard.notifications.index'),
            'markAllReadUrl' => route('dashboard.notifications.mark-all-read'),
            'notifications' => $notifications->map(function ($notification) {
                $data = $notification->data ?? [];

                return [
                    'id' => $notification->id,
                    'title' => $data['title'] ?? 'Notification',
                    'message' => $data['message'] ?? '',
                    'status' => $notification->read_at ? 'read' : 'unread',
                    'status_label' => $notification->read_at ? 'Read' : 'Unread',
                    'time' => optional($notification->created_at)?->diffForHumans() ?? 'Just now',
                    'open_url' => route('dashboard.notifications.show', $notification->id),
                ];
            })->values(),
        ]);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $source = $this->notificationSource($request);

        (clone $source)->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Notifications updated.');
    }

    public function show(Request $request, string $notificationId): RedirectResponse|View
    {
        $source = $this->notificationSource($request);

        $notification = $source->find($notificationId);

        if (! $notification) {
            return redirect()
                ->route('dashboard.notifications.index')
                ->with('error', 'Notification not found.');
        }

        if (! $notification->read_at) {
            $notification->markAsRead();
        }

        return view('dashboard.notifications.show', [
            'notification' => $notification,
        ]);
    }

    private function notificationSource(Request $request): mixed
    {
        return $request->user()->notifications();
    }
}

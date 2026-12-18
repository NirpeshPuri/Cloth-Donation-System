<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Check if user is admin or regular user
        if (Auth::guard('admin')->check()) {
            $notifications = Notification::where('admin_id', Auth::guard('admin')->id())
                ->where('recipient_type', 'admin')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $notifications = Notification::where('user_id', Auth::id())
                ->where('recipient_type', 'user')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return view('user.notifications', compact('notifications'));
    }

    public function latest()
    {
        $user = Auth::user();

        // Check if user is admin or regular user
        if (Auth::guard('admin')->check()) {
            $notifications = NotificationHelper::getAdminNotifications(Auth::guard('admin')->id(), 10);
            $unreadCount = NotificationHelper::getAdminUnreadCount(Auth::guard('admin')->id());
        } else {
            $notifications = NotificationHelper::getUserNotifications(Auth::id(), 10);
            $unreadCount = NotificationHelper::getUserUnreadCount(Auth::id());
        }

        return response()->json([
            'notifications' => $notifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->message,
                    'is_read' => $notification->is_read,
                    'time_ago' => $notification->created_at->diffForHumans(),
                ];
            }),
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAllAsRead()
    {
        if (Auth::guard('admin')->check()) {
            Notification::where('admin_id', Auth::guard('admin')->id())
                ->where('recipient_type', 'admin')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } else {
            Notification::where('user_id', Auth::id())
                ->where('recipient_type', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);

        // Check if user owns this notification
        if (Auth::guard('admin')->check()) {
            if ($notification->admin_id !== Auth::guard('admin')->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        } else {
            if ($notification->user_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);

        // Check if user owns this notification
        if (Auth::guard('admin')->check()) {
            if ($notification->admin_id !== Auth::guard('admin')->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        } else {
            if ($notification->user_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $notification->delete();

        return response()->json(['success' => true]);
    }
}

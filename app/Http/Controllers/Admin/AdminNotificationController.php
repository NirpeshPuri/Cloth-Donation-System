<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    /**
     * Display all admin notifications
     */
    public function index()
    {
        $notifications = Notification::where('admin_id', Auth::guard('admin')->id())
            ->where('recipient_type', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Get latest notifications for dropdown (AJAX)
     */
    public function latest()
    {
        $notifications = Notification::where('admin_id', Auth::guard('admin')->id())
            ->where('recipient_type', 'admin')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->message,
                    'is_read' => $notification->is_read,
                    'time_ago' => $notification->created_at->diffForHumans(),
                    'icon' => $this->getIcon($notification->type),
                    'color' => $this->getColor($notification->type),
                ];
            });

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => Notification::where('admin_id', Auth::guard('admin')->id())
                ->where('recipient_type', 'admin')
                ->where('is_read', false)
                ->count(),
        ]);
    }

    /**
     * Mark a single notification as read
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('admin_id', Auth::guard('admin')->id())
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead()
    {
        Notification::where('admin_id', Auth::guard('admin')->id())
            ->where('recipient_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a notification
     */
    public function destroy($id)
    {
        $notification = Notification::where('admin_id', Auth::guard('admin')->id())
            ->where('id', $id)
            ->firstOrFail();

        $notification->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Get icon for notification type
     */
    private function getIcon($type)
    {
        $icons = [
            'request_summary' => 'fa-clipboard-list',
            'donation_summary' => 'fa-gift',
            'request' => 'fa-hand-holding-heart',
            'donation' => 'fa-box-open',
            'cancelled' => 'fa-times-circle',
            'system' => 'fa-cog',
            'user_registration' => 'fa-user-plus',
        ];

        return $icons[$type] ?? 'fa-bell';
    }

    /**
     * Get color for notification type
     */
    private function getColor($type)
    {
        $colors = [
            'request_summary' => '#3b82f6',  // Blue
            'donation_summary' => '#10b981', // Green
            'request' => '#3b82f6',          // Blue
            'donation' => '#10b981',         // Green
            'cancelled' => '#ef4444',        // Red
            'system' => '#6b7280',           // Gray
            'user_registration' => '#8b5cf6', // Purple
        ];

        return $colors[$type] ?? '#6b7280';
    }
}

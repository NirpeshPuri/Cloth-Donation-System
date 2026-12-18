<?php

namespace App\Helpers;

use App\Models\Admin;
use App\Models\Notification;

class NotificationHelper
{
    /**
     * Send notification to a user
     */
    public static function sendToUser($userId, $message)
    {
        return Notification::create([
            'user_id' => $userId,
            'admin_id' => null,
            'message' => $message,
            'is_read' => false,
            'recipient_type' => 'user',
        ]);
    }

    /**
     * Send notification to an admin
     */
    public static function sendToAdmin($adminId, $message)
    {
        return Notification::create([
            'user_id' => null,
            'admin_id' => $adminId,
            'message' => $message,
            'is_read' => false,
            'recipient_type' => 'admin',
        ]);
    }

    /**
     * Send notification to all admins
     */
    public static function sendToAllAdmins($message)
    {
        $admins = Admin::all();
        foreach ($admins as $admin) {
            self::sendToAdmin($admin->id, $message);
        }
    }

    /**
     * Get unread count for a user
     */
    public static function getUserUnreadCount($userId)
    {
        return Notification::where('user_id', $userId)
            ->where('recipient_type', 'user')
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get unread count for an admin
     */
    public static function getAdminUnreadCount($adminId)
    {
        return Notification::where('admin_id', $adminId)
            ->where('recipient_type', 'admin')
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get latest notifications for a user
     */
    public static function getUserNotifications($userId, $limit = 10)
    {
        return Notification::where('user_id', $userId)
            ->where('recipient_type', 'user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get latest notifications for an admin
     */
    public static function getAdminNotifications($adminId, $limit = 10)
    {
        return Notification::where('admin_id', $adminId)
            ->where('recipient_type', 'admin')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}

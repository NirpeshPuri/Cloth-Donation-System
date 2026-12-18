<?php

namespace App\Models;

use App\Events\NewNotificationEvent;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'admin_id',
        'message',
        'type',
        'is_read',
        'recipient_type',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function markAsUnread()
    {
        $this->update(['is_read' => false]);
    }

    public function getIsReadAttribute($value)
    {
        return (bool) $value;
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // Get recipient ID for broadcasting
    public function getRecipientId()
    {
        return $this->recipient_type === 'admin' ? $this->admin_id : $this->user_id;
    }

    // Get recipient type for channel
    public function getRecipientChannel()
    {
        return $this->recipient_type === 'admin' ? 'admin.'.$this->admin_id : 'user.'.$this->user_id;
    }

    // Broadcast after a notification is created or its displayed state changes.
    // The event is dispatched after an open database transaction commits.
    protected static function booted()
    {
        static::created(function ($notification) {
            broadcast(new NewNotificationEvent($notification));
        });

        static::updated(function ($notification) {
            if ($notification->wasChanged(['message', 'is_read'])) {
                broadcast(new NewNotificationEvent($notification));
            }
        });
    }
}

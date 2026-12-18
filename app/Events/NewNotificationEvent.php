<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewNotificationEvent implements ShouldBroadcastNow, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;

    public function __construct($notification)
    {
        $this->notification = $notification;
        \Log::info('Notification event created', [
            'id' => $notification->id,
            'recipient_type' => $notification->recipient_type,
            'recipient_id' => $notification->getRecipientId(),
        ]);
    }

    public function broadcastOn()
    {
        $channel = $this->notification->recipient_type === 'admin'
            ? 'admin.'.$this->notification->admin_id
            : 'user.'.$this->notification->user_id;

        \Log::info('Broadcasting on channel: '.$channel);

        return new PrivateChannel($channel);
    }

    public function broadcastAs()
    {
        return 'notification.new';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->notification->id,
            'message' => $this->notification->message,
            'is_read' => $this->notification->is_read,
            'recipient_type' => $this->notification->recipient_type,
            'time_ago' => $this->notification->created_at->diffForHumans(),
        ];
    }
}

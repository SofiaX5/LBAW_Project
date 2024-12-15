<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EventNotif implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user_id;

    // Creates the message to be sent when the event is triggered.
    public function __construct($data, $user_id) {
        $this->message = $data;
        $this->user_id = $user_id;
    }

    // Name of the channel created in Pusher.
    public function broadcastOn() {
        return new Channel('user.' . $this->user_id);
    }

    public function broadcastWith()
    {
        return ['message' => $this->message];
    }

    // Name of the generated notification.
    public function broadcastAs() {
        return 'notification-event';
    }
}

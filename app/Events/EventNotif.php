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

    // Creates the message to be sent when the event is triggered.
    public function __construct($data) {
        $this->message = 'Event: ' . $data;
    }

    // Name of the channel created in Pusher.
    public function broadcastOn() {
        return 'gather_go';
    }

    // Name of the generated notification.
    public function broadcastAs() {
        return 'notification-event';
    }
}


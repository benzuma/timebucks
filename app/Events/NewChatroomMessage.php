<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewChatroomMessage implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    public function __construct(public $chatroom)
    {
        // dd('dkdkd');
    }

    public function broadcastAs()
    {
        return config('app.chatroom-events.messages');
    }


    public function broadcastWith()
    {
        return ['data' => $this->chatroom];
    }



    public function broadcastOn(): array
    {
        return [
            new Channel('chatroom'),
        ];
    }
}

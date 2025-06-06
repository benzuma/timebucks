<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Routing\Middleware\ThrottleRequestsWithRedis;
use Illuminate\Support\Facades\Cache;

class ChatroomOnlineUsers implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $onlineUsers;

    public function __construct()
    {
        $onlineUsers = Cache::get('chatroomOnlineUsers');

        if (!$onlineUsers) {
            $this->onlineUsers  = 5022;
            Cache::put('chatroomOnlineUsers', $this->onlineUsers);
        } else {

            if ($onlineUsers < fake()->numberBetween(5000, 10000)) {
                $this->onlineUsers =  $onlineUsers + fake()->numberBetween(1, 30);
            } else if ($onlineUsers > fake()->numberBetween(10000, 13000)) {
                $this->onlineUsers =  $onlineUsers - fake()->numberBetween(1, 30);
            } else {
                $this->onlineUsers =  fake()->boolean ? $onlineUsers + fake()->numberBetween(1, 20) : $onlineUsers - fake()->numberBetween(1, 20);
            }

            Cache::put('chatroomOnlineUsers', $this->onlineUsers);
        }

        // dd($this->onlineUsers);
    }

    public function broadcastWith()
    {
        // dd($this->onlineUsers);
        return ['data' => $this->onlineUsers];
    }

    public function broadcastAs()
    {
        return  config('app.chatroom-events.online-users');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('chatroom'),
        ];
    }
}

<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
// ...existing code...
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
// ...existing code...

class CommentCreated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public int $postId;

    public function __construct(int $postId)
    {
        $this->postId = $postId;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('posts');
    }

    public function broadcastWith(): array
    {
        return [
            'postId' => $this->postId,
        ];
    }

    public function broadcastAs(): string
    {
        return 'CommentCreated';
    }
}
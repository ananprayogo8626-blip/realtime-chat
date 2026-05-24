<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn(): array {
        return [
            new PrivateChannel('room.' . $this->message->room_id),
        ];
    }

    public function broadcastAs(): string {
        return 'MessageSent';
    }

    public function broadcastWith(): array {
        return [
            'id'         => $this->message->id,
            'body'       => $this->message->body,
            'user'       => $this->message->user->name,
            'user_id'    => $this->message->user_id,
            'created_at' => $this->message->created_at->format('H:i'),
        ];
    }
}
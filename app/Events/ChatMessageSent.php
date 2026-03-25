<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcast
{
    public $message;
    public $from;

    public function __construct($message, $from)
    {
        $this->message = $message;
        $this->from = $from;
    }
    public function broadcastAs(): string{
        return 'mensaje-enviado';
    }
    public function broadcastOn()
    {
        return new Channel('chat-condominio');
    }
}

<?php
namespace App\Events;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
class MessageSent implements ShouldBroadcastNow {
    public function __construct(public int $roomId){}
    public function broadcastOn(): array { return [new PrivateChannel('room.'.$this->roomId)]; }
}

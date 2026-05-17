<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Gunakan ShouldBroadcastNow agar instan
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HealthLogUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $mountainId;

    public function __construct($mountainId)
    {
        $this->mountainId = $mountainId;
    }

    public function broadcastOn()
    {
        return new Channel('mountain-health.' . $this->mountainId);
    }

    public function broadcastAs()
    {
        return 'health.updated';
    }
}
<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WorkspaceSwitched
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int|string $userId,
        public readonly string $fromWorkspace,
        public readonly string $toWorkspace,
        public readonly string $time,
        public readonly string $device,
        public readonly int $duration
    ) {}
}

<?php

namespace App\Events;

use App\Models\QuoteRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuoteRequestSubmitted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $quoteRequest;

    /**
     * Create a new event instance.
     */
    public function __construct(QuoteRequest $quoteRequest)
    {
        $this->quoteRequest = $quoteRequest;
    }
}

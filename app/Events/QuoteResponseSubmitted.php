<?php

namespace App\Events;

use App\Models\QuoteResponse;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuoteResponseSubmitted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $quoteResponse;

    /**
     * Create a new event instance.
     */
    public function __construct(QuoteResponse $quoteResponse)
    {
        $this->quoteResponse = $quoteResponse;
    }
}

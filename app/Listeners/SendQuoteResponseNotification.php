<?php

namespace App\Listeners;

use App\Events\QuoteResponseSubmitted;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendQuoteResponseNotification implements ShouldQueue
{
    protected $notificationService;

    /**
     * Create the event listener.
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the event.
     */
    public function handle(QuoteResponseSubmitted $event): void
    {
        $quoteResponse = $event->quoteResponse;
        $quoteRequest = $quoteResponse->quoteRequest;
        $customer = $quoteRequest->user;
        $vendor = $quoteResponse->vendor;

        // Notify the customer that a vendor has responded
        $this->notificationService->sendToUser($customer, [
            'title' => 'New Quote Response',
            'message' => 'Vendor ' . $vendor->name . ' has submitted a response to your quote request "' . $quoteRequest->title . '".',
            'action_text' => 'View Response',
            'action_url' => route('user.quotes.show', $quoteRequest->id),
            'type' => 'quote_response_received',
            'category' => 'marketplace',
            'priority' => 'high'
        ]);
    }
}

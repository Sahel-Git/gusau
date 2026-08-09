<?php

namespace App\Listeners;

use App\Events\QuoteRequestSubmitted;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendQuoteRequestNotification implements ShouldQueue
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
    public function handle(QuoteRequestSubmitted $event): void
    {
        $quoteRequest = $event->quoteRequest;
        $user = $quoteRequest->user;

        // Notify the user who submitted the request
        $this->notificationService->sendToUser($user, [
            'title' => 'Quote Request Received',
            'message' => 'Your quote request "' . $quoteRequest->title . '" has been received and is now pending.',
            'action_text' => 'View Request',
            'action_url' => route('user.quotes.show', $quoteRequest->id),
            'type' => 'quote_request_received',
            'category' => 'marketplace',
            'priority' => 'low'
        ]);

        // Notify admins about the new quote request
        $this->notificationService->sendToAdmins([
            'title' => 'New Quote Request',
            'message' => 'A new quote request "' . $quoteRequest->title . '" was submitted by ' . $user->name . '.',
            'action_text' => 'View Dashboard',
            'action_url' => route('admin.dashboard'),
            'type' => 'new_quote_request',
            'category' => 'marketplace',
            'priority' => 'medium'
        ]);
    }
}

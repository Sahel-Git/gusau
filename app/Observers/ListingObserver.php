<?php

namespace App\Observers;

use App\Models\Listing;
use App\Notifications\VendorNotification;
use App\Services\NotificationService;

class ListingObserver
{
    /**
     * Handle the Listing "updated" event.
     */
    public function updated(Listing $listing): void
    {
        if ($listing->wasChanged('status')) {
            $notificationService = app(NotificationService::class);
            
            $vendor = $listing->vendor;

            if ($vendor) {
                if ($listing->status === 'approved') {
                    $notificationService->sendToVendor($vendor, [
                        'title' => 'Listing Approved',
                        'message' => 'Your listing "' . $listing->title . '" has been approved and is now live on the marketplace.',
                        'action_text' => 'View Listing',
                        'action_url' => route('listing.show', $listing->slug),
                        'type' => 'listing_approved',
                        'category' => 'marketplace',
                        'priority' => 'normal',
                    ]);
                } elseif ($listing->status === 'changes_requested') {
                    $notificationService->sendToVendor($vendor, [
                        'title' => 'Listing Needs Changes',
                        'message' => 'Your listing "' . $listing->title . '" requires changes before approval.',
                        'action_text' => 'View Listing',
                        'action_url' => route('vendor.listings'),
                        'type' => 'listing_changes_requested',
                        'category' => 'marketplace',
                        'priority' => 'high',
                    ]);
                } elseif ($listing->status === 'rejected') {
                    $notificationService->sendToVendor($vendor, [
                        'title' => 'Listing Rejected',
                        'message' => 'Your listing "' . $listing->title . '" has been rejected and requires your attention.',
                        'action_text' => 'View Listing',
                        'action_url' => route('vendor.listings'),
                        'type' => 'listing_rejected',
                        'category' => 'marketplace',
                        'priority' => 'high',
                    ]);
                }
                
                \App\Services\AuditLogger::log(
                    action: 'ListingStatusUpdated',
                    target: "Listing:{$listing->id}",
                    context: ['status' => $listing->status]
                );
            }
        }
    }
}

<?php

namespace App\Observers;

use App\Models\Store;
use App\Notifications\VendorNotification;
use App\Services\NotificationService;

class StoreObserver
{
    /**
     * Handle the Store "updated" event.
     */
    public function updated(Store $store): void
    {
        $notificationService = app(NotificationService::class);
        $user = $store->user;

        if ($user) {
            // Handle main store status
            if ($store->wasChanged('status')) {
                if ($store->status === 'active') {
                    $notificationService->sendToUser($user, [
                        'title' => 'Store Approved',
                        'message' => 'Your store "' . $store->name . '" has been approved and is now active.',
                        'action_text' => 'View Vendor Dashboard',
                        'action_url' => route('vendor.dashboard'),
                        'type' => 'store_approved',
                        'category' => 'account',
                        'priority' => 'high',
                    ]);
                } elseif ($store->status === 'suspended') {
                    $notificationService->sendToUser($user, [
                        'title' => 'Store Suspended',
                        'message' => 'Your store "' . $store->name . '" has been suspended by administration.',
                        'action_text' => 'Contact Support',
                        'action_url' => route('contact'),
                        'type' => 'store_suspended',
                        'category' => 'account',
                        'priority' => 'critical',
                    ]);
                }
            }

            // Handle business registration status (which is effectively registration rejection)
            if ($store->wasChanged('business_reg_status')) {
                if ($store->business_reg_status === 'rejected') {
                    $notificationService->sendToUser($user, [
                        'title' => 'Business Registration Rejected',
                        'message' => 'Your business registration for "' . $store->name . '" was rejected. Reason: ' . ($store->business_reg_rejection_reason ?? 'Not specified.'),
                        'action_text' => 'View Details',
                        'action_url' => route('vendor.store.profile'),
                        'type' => 'store_reg_rejected',
                        'category' => 'account',
                        'priority' => 'high',
                    ]);
                }
            }
            if ($store->wasChanged('status')) {
                \App\Services\AuditLogger::log(
                    action: 'StoreStatusUpdated',
                    target: "Store:{$store->id}",
                    context: ['status' => $store->status]
                );
            }

            if ($store->wasChanged('business_reg_status')) {
                \App\Services\AuditLogger::log(
                    action: 'StoreBusinessRegUpdated',
                    target: "Store:{$store->id}",
                    context: ['business_reg_status' => $store->business_reg_status]
                );
            }
        }
    }
}

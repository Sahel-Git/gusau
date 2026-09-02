<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Store;
use RuntimeException;

class PaystackRecipientService
{
    /**
     * Creates or retrieves a Paystack recipient code for the given store.
     * Updates the Store model with the recipient code.
     */
    public function resolveRecipient(Store $store): string
    {
        if ($store->recipient_code) {
            return $store->recipient_code;
        }

        if (!$store->account_name || !$store->account_number || !$store->bank_code) {
            throw new RuntimeException("Store {$store->id} lacks complete bank details to create a Paystack recipient.");
        }

        // If in simulation mode, mock recipient code
        if (config('services.paystack.mode') !== 'live') {
            Log::info("PaystackRecipientService (MOCK MODE): Simulating recipient creation for Store {$store->id}");
            $store->update(['recipient_code' => 'RCP_sim_' . uniqid()]);
            return $store->recipient_code;
        }

        $secret = config('services.paystack.secret');
        if (!$secret) {
            throw new RuntimeException("Paystack secret key is missing.");
        }

        $response = Http::withToken($secret)
            ->post('https://api.paystack.co/transferrecipient', [
                'type' => 'nuban',
                'name' => $store->account_name,
                'account_number' => $store->account_number,
                'bank_code' => $store->bank_code,
                'currency' => config('services.paystack.currency', 'NGN'),
            ]);

        if ($response->failed()) {
            Log::error("Paystack Recipient Creation Failed", [
                'store_id' => $store->id,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            throw new RuntimeException("Failed to create Paystack recipient: " . ($response->json('message') ?? 'Unknown API Error'));
        }

        $recipientCode = $response->json('data.recipient_code');
        if (!$recipientCode) {
            throw new RuntimeException("Paystack did not return a recipient_code.");
        }

        $store->update(['recipient_code' => $recipientCode]);

        return $recipientCode;
    }
}

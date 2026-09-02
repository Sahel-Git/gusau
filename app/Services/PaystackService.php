<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    /**
     * Initiates a transfer to a vendor's bank account via Paystack Transfer API.
     * Expects amount in integer Kobo.
     */
    public function transfer(int $amountKobo, string $recipientCode, string $reference)
    {
        if (config('services.paystack.mode') !== 'live') {
            Log::info("PaystackService (MOCK MODE): Simulating Paystack Transfer", [
                'amount_kobo' => $amountKobo,
                'recipient' => $recipientCode,
                'reference' => $reference
            ]);
            
            return [
                'status' => true,
                'message' => 'Transfer queued successfully',
                'data' => [
                    'reference' => $reference,
                    'transfer_code' => 'TRF_sim_' . rand(10000, 99999),
                ],
            ];
        }

        $secret = config('services.paystack.secret');
        if (!$secret) {
            throw new \RuntimeException("Paystack secret key is missing.");
        }

        $response = Http::withToken($secret)
            ->post('https://api.paystack.co/transfer', [
                'source' => 'balance',
                'amount' => $amountKobo,
                'recipient' => $recipientCode,
                'reason' => 'SahelEnergy Payout',
                'reference' => $reference,
            ]);

        if ($response->failed()) {
            Log::error("Paystack Transfer API Failed", [
                'status' => $response->status(),
                'body' => $response->json(),
                'reference' => $reference,
            ]);
            throw new \RuntimeException("Paystack transfer failed: " . ($response->json('message') ?? 'Unknown API error'));
        }

        return $response->json();
    }

    /**
     * Verifies the status of a transfer via Paystack API using its reference.
     */
    public function verifyTransfer(string $reference): ?array
    {
        if (config('services.paystack.mode') !== 'live') {
            Log::info("PaystackService (MOCK MODE): Simulating Paystack Transfer Verification", [
                'reference' => $reference
            ]);

            if (str_starts_with($reference, 'SIM_FAIL')) {
                return ['status' => true, 'data' => ['status' => 'failed']];
            }
            if (str_starts_with($reference, 'SIM_PENDING')) {
                return ['status' => true, 'data' => ['status' => 'pending']];
            }
            if (str_starts_with($reference, 'SIM_REVERSED')) {
                return ['status' => true, 'data' => ['status' => 'reversed']];
            }
            if (str_starts_with($reference, 'SIM_UNKNOWN')) {
                // Simulate 404
                throw new \Illuminate\Http\Client\RequestException(new \Illuminate\Http\Client\Response(
                    new \GuzzleHttp\Psr7\Response(404, [], json_encode(['status' => false, 'message' => 'Transfer not found']))
                ));
            }

            return ['status' => true, 'data' => ['status' => 'success']];
        }

        $secret = config('services.paystack.secret');
        if (!$secret) {
            throw new \RuntimeException("Paystack secret key is missing.");
        }

        $response = Http::withToken($secret)->get("https://api.paystack.co/transfer/verify/{$reference}");

        $response->throw();

        return $response->json();
    }

    /**
     * Helper to verify Paystack Webhook signatures.
     */
    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $secret = env('PAYSTACK_SECRET_KEY', 'dummy-secret');
        return hash_equals(hash_hmac('sha512', $payload, $secret), $signature);
    }
}

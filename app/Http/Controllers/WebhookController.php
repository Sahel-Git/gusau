<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPaystackWebhook;
use App\Models\WebhookEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * WebhookController
 *
 * Handles incoming Paystack webhook POST requests.
 * Route is protected by VerifyPaystackSignature middleware — by the time
 * this controller runs, the signature has already been verified.
 *
 * Responsibilities (synchronous — must complete in <5s):
 *  1. Build the composite idempotency key: "<event_type>:<transaction_id>"
 *  2. Durably persist the raw payload + signature to webhook_events BEFORE
 *     dispatching any async job.
 *  3. Detect duplicate deliveries via UNIQUE(event_id) constraint and
 *     return 200 OK without dispatching a redundant job.
 *  4. Dispatch ProcessPaystackWebhook to the queue.
 *  5. Always return 200 — Paystack retries on non-2xx.
 */
class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload   = $request->json()->all();
        $eventType = $payload['event'] ?? 'unknown';
        $signature = $request->header('x-paystack-signature');

        // ── Build the idempotency key ─────────────────────────────────────────
        // We use Paystack's data.id (their internal transaction record ID) +
        // the event type. This combination is stable and unique per event type
        // even under retries of the same transaction.
        // Paystack guarantees data.id is unique per charge event.
        $transactionId = $payload['data']['id'] ?? null;

        if (!$transactionId) {
            Log::warning('WebhookController: Payload missing data.id', ['event' => $eventType]);
            // Return 200 so Paystack stops retrying an unprocessable event
            return response()->json(['message' => 'Accepted'], 200);
        }

        $eventId = $eventType . ':' . $transactionId;

        // ── Durable persistence BEFORE queue dispatch ─────────────────────────
        // If this insert succeeds, the payload is on disk. Even if the server
        // crashes before the Job is dispatched, the record exists for recovery.
        $webhookEvent = null;

        try {
            DB::beginTransaction();

            $webhookEvent = WebhookEvent::create([
                'event_id'   => $eventId,
                'event_type' => $eventType,
                'signature'  => $signature,
                'payload'    => $payload,
                'status'     => 'received',
            ]);

            DB::commit();

        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            DB::rollBack();
            // ── Duplicate delivery ─────────────────────────────────────────────
            // The UNIQUE(event_id) constraint fired — Paystack delivered this
            // event before (or simultaneously). Return 200 safely.
            Log::info('WebhookController: Duplicate webhook delivery ignored', [
                'event_id'   => $eventId,
                'event_type' => $eventType,
            ]);
            return response()->json(['message' => 'Already received'], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('WebhookController: Failed to persist webhook event', [
                'event_id' => $eventId,
                'error'    => $e->getMessage(),
            ]);
            // Return 500 so Paystack retries — we did NOT lose the event
            return response()->json(['message' => 'Server error'], 500);
        }

        // ── Dispatch async Job ────────────────────────────────────────────────
        // Payload is safely on disk. The Job reads from webhook_events by ID.
        ProcessPaystackWebhook::dispatch($webhookEvent->id);

        return response()->json(['message' => 'Accepted'], 200);
    }
}

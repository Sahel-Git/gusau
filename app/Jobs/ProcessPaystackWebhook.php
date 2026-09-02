<?php

namespace App\Jobs;

use App\Models\WebhookEvent;
use App\Services\Payment\PaymentFinalizerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * ProcessPaystackWebhook
 *
 * Queued Job dispatched by WebhookController after the payload has been
 * durably persisted to webhook_events. This Job is responsible for
 * calling PaymentFinalizerService for charge.success events.
 *
 * Idempotency:
 *  - The WebhookEvent record is the gate. If it is already 'processed',
 *    this Job exits immediately without re-finalizing.
 *  - PaymentFinalizerService itself is idempotent (already-paid guard).
 *  - Both layers cooperate to prevent any double-fulfillment.
 *
 * Retry behaviour:
 *  - 3 attempts with exponential back-off.
 *  - On permanent failure, webhook_events.status → 'failed' with error_message.
 */
class ProcessPaystackWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 60];

    public function __construct(
        private readonly int $webhookEventId
    ) {}

    public function handle(PaymentFinalizerService $finalizer): void
    {
        $event = WebhookEvent::find($this->webhookEventId);

        if (!$event) {
            Log::warning('ProcessPaystackWebhook: WebhookEvent not found', [
                'webhook_event_id' => $this->webhookEventId,
            ]);
            return;
        }

        // ── Idempotency gate ──────────────────────────────────────────────────
        if ($event->status === 'processed' || $event->status === 'ignored') {
            Log::info('ProcessPaystackWebhook: Event already handled, skipping', [
                'webhook_event_id' => $this->webhookEventId,
                'status'           => $event->status,
            ]);
            return;
        }

        if ($event->event_type === 'charge.success') {
            $reference = $event->payload['data']['reference'] ?? null;
            if (!$reference) {
                $this->failWithMissingReference($event);
                return;
            }
            $this->handleChargeSuccess($finalizer, $event, $reference);
            return;
        }

        if (in_array($event->event_type, ['transfer.success', 'transfer.failed', 'transfer.reversed'])) {
            $reference = $event->payload['data']['reference'] ?? null;
            if (!$reference) {
                $this->failWithMissingReference($event);
                return;
            }
            $this->handleTransferEvent($event, $reference);
            return;
        }

        $event->update(['status' => 'ignored', 'processed_at' => now()]);
        Log::info('ProcessPaystackWebhook: Non-charge/non-transfer event ignored', [
            'event_type' => $event->event_type,
        ]);
    }

    private function failWithMissingReference(WebhookEvent $event): void
    {
        $event->update([
            'status'        => 'failed',
            'processed_at'  => now(),
            'error_message' => 'Missing reference in payload',
        ]);
        Log::error('ProcessPaystackWebhook: Missing reference in payload', [
            'webhook_event_id' => $this->webhookEventId,
        ]);
    }

    private function handleChargeSuccess(PaymentFinalizerService $finalizer, WebhookEvent $event, string $reference): void
    {
        $result = $finalizer->finalize($reference);

        if ($result['finalized'] || $result['already_paid']) {
            $event->update(['status' => 'processed', 'processed_at' => now()]);

            Log::info('ProcessPaystackWebhook: Finalized successfully', [
                'reference'        => $reference,
                'already_paid'     => $result['already_paid'],
                'webhook_event_id' => $this->webhookEventId,
            ]);
        } else {
            Log::error('ProcessPaystackWebhook: Finalization failed, will retry', [
                'reference'        => $reference,
                'message'          => $result['message'],
                'webhook_event_id' => $this->webhookEventId,
            ]);

            if (($result['message'] ?? '') === 'stock_exhausted') {
                $event->update([
                    'status'        => 'failed',
                    'processed_at'  => now(),
                    'error_message' => 'Stock exhausted after successful payment for reference: ' . $reference,
                ]);
                $this->fail(new \RuntimeException('Stock exhausted — manual intervention required for reference: ' . $reference));
                return;
            }

            throw new \RuntimeException('Finalization failed: ' . ($result['message'] ?? 'unknown'));
        }
    }

    private function handleTransferEvent(WebhookEvent $event, string $reference): void
    {
        // transfer.success -> success, transfer.failed -> failed, transfer.reversed -> reversed
        $paystackStatus = explode('.', $event->event_type)[1];
        
        $withdrawalFinalizer = app(\App\Services\Payment\WithdrawalFinalizerService::class);
        $withdrawalFinalizer->finalize($reference, $paystackStatus);

        $event->update(['status' => 'processed', 'processed_at' => now()]);
        
        Log::info('ProcessPaystackWebhook: Transfer event processed successfully', [
            'event_type' => $event->event_type,
            'reference'  => $reference,
        ]);
    }

    /**
     * Handle permanent Job failure after all retries are exhausted.
     */
    public function failed(\Throwable $exception): void
    {
        $event = WebhookEvent::find($this->webhookEventId);

        if ($event && $event->status !== 'processed') {
            $event->update([
                'status'        => 'failed',
                'processed_at'  => now(),
                'error_message' => $exception->getMessage(),
            ]);
        }

        Log::critical('ProcessPaystackWebhook: Permanently failed', [
            'webhook_event_id' => $this->webhookEventId,
            'error'            => $exception->getMessage(),
        ]);
    }
}

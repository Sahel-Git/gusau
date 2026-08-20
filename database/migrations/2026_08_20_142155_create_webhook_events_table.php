<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the webhook_events table for durable Paystack webhook recording.
     *
     * Design:
     *  - event_id  = Paystack's data.id (the transaction ID) + event type,
     *                making a stable natural idempotency key per event type.
     *                e.g. "charge.success:123456789"
     *  - signature = The raw x-paystack-signature header for audit / replay-proof.
     *  - payload   = The entire raw JSON body for forensic auditability.
     *  - status    = 'received' immediately on ingestion, 'processed' after Job
     *                completes, 'failed' after all retries exhausted.
     *  - UNIQUE(event_id) enforces exactly-once job dispatch at the DB level.
     */
    public function up(): void
    {
        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();

            // Composite idempotency key: "<event_type>:<paystack_transaction_id>"
            // e.g. "charge.success:987654321"
            $table->string('event_id')->unique();

            // The Paystack event type (e.g. "charge.success", "charge.dispute.create")
            $table->string('event_type');

            // Raw x-paystack-signature header — stored for audit and post-hoc verification.
            $table->string('signature')->nullable();

            // Full raw JSON body from Paystack — never mutated.
            $table->json('payload');

            // 'received' → webhook ingested, job queued.
            // 'processed' → PaymentFinalizerService completed successfully.
            // 'failed' → all Job retries exhausted.
            // 'ignored' → duplicate or irrelevant event safely skipped.
            $table->enum('status', ['received', 'processed', 'failed', 'ignored'])
                  ->default('received');

            // Set when Job finishes (success or failure).
            $table->timestamp('processed_at')->nullable();

            // Error message stored on permanent failure.
            $table->text('error_message')->nullable();

            $table->timestamps();

            // Index for fast event_type queries (e.g. find all charge.success events).
            $table->index('event_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_events');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds a UNIQUE constraint to orders.payment_reference to prevent
     * duplicate orders from concurrent verification of the same Paystack
     * reference. Also indexes transactions.payment_reference.
     *
     * SAFETY: Aborts if duplicate payment_reference values are found.
     */
    public function up(): void
    {
        // ── Duplicate-safety guard ──────────────────────────────────────────
        // If any duplicate payment_reference values exist the UNIQUE migration
        // would fail with an opaque DB error. We abort early with a clear
        // message so a manual data-repair step can be taken instead.
        $duplicates = DB::table('orders')
            ->whereNotNull('payment_reference')
            ->select('payment_reference', DB::raw('COUNT(*) as cnt'))
            ->groupBy('payment_reference')
            ->having('cnt', '>', 1)
            ->get();

        if ($duplicates->isNotEmpty()) {
            $refs = $duplicates->pluck('payment_reference')->implode(', ');
            throw new \RuntimeException(
                "SPRINT 8.5-B MIGRATION ABORTED: Duplicate payment_reference values found in orders table.\n" .
                "Duplicate refs: {$refs}\n" .
                "Manually resolve duplicates before re-running this migration."
            );
        }
        // ────────────────────────────────────────────────────────────────────

        Schema::table('orders', function (Blueprint $table) {
            // Drop the existing non-unique index before adding the unique one.
            // The index was named by Laravel convention.
            $table->dropIndex('orders_payment_reference_index');

            // Add UNIQUE constraint on (payment_reference, store_id)
            // This is the authoritative duplicate-order guard while allowing split orders
            // from a multi-vendor cart checkout.
            $table->unique(['payment_reference', 'store_id'], 'orders_payment_reference_unique');
        });

        Schema::table('transactions', function (Blueprint $table) {
            // transactions.payment_reference had no index at all.
            $table->index('payment_reference', 'transactions_payment_reference_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique('orders_payment_reference_unique');
            $table->index('payment_reference', 'orders_payment_reference_index');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_payment_reference_index');
        });
    }
};

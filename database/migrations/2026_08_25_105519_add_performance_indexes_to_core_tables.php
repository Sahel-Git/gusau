<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->index('user_id', 'stores_user_id_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('user_id', 'orders_user_id_index');
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            $table->index('user_id', 'quote_requests_user_id_index');
        });

        Schema::table('service_bookings', function (Blueprint $table) {
            $table->index('user_id', 'service_bookings_user_id_index');
            $table->index('store_id', 'service_bookings_store_id_index');
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->index('store_id', 'listings_store_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropIndex('stores_user_id_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_id_index');
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropIndex('quote_requests_user_id_index');
        });

        Schema::table('service_bookings', function (Blueprint $table) {
            $table->dropIndex('service_bookings_user_id_index');
            $table->dropIndex('service_bookings_store_id_index');
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex('listings_store_id_index');
        });
    }
};

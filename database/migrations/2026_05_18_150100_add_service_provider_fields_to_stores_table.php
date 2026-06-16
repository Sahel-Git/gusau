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
            $table->string('city')->nullable()->after('bio');
            $table->string('state')->nullable()->after('city');
            $table->string('availability_status')->default('offline')->after('status'); // offline, available_now, available_today, busy
            
            // Strategic indexes for unified discovery performance
            $table->index('city');
            $table->index('state');
            $table->index('availability_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropIndex(['city']);
            $table->dropIndex(['state']);
            $table->dropIndex(['availability_status']);
            $table->dropColumn(['city', 'state', 'availability_status']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MVP TRANSITIONAL FIELD — Phase 2.2
     *
     * activation_seen_at is a temporary nullable timestamp used to determine
     * whether a member has passed through the Activation Experience.
     *
     * INTENDED TO BE REPLACED in a future phase once activity-based routing
     * is available (e.g. when orders(), quotes(), savedItems() relationships
     * exist on the User model). At that point, this field should be dropped
     * and the /dashboard resolver updated to use real activity data.
     *
     * Do NOT use this field for business logic, CRM, or analytics.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('activation_seen_at')->nullable()->after('onboarding_completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('activation_seen_at');
        });
    }
};

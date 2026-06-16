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
        Schema::table('listings', function (Blueprint $table) {
            $table->string('service_area')->nullable()->after('type');
            $table->string('city')->nullable()->after('service_area');
            $table->string('state')->nullable()->after('city');
            $table->integer('radius_km')->nullable()->after('state');
            $table->json('availability')->nullable()->after('radius_km');
            $table->float('rating_avg')->default(0)->after('availability');
            $table->integer('reviews_count')->default(0)->after('rating_avg');
            $table->string('response_time')->nullable()->after('reviews_count'); // e.g. "Within 1 hour"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn([
                'service_area', 'city', 'state', 'radius_km', 
                'availability', 'rating_avg', 'reviews_count', 'response_time'
            ]);
        });
    }
};

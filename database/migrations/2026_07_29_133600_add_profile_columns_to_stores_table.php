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
            $table->json('business_types')->nullable()->after('bio');
            $table->json('specializations')->nullable()->after('business_types');
            $table->string('lga')->nullable()->after('state');
            $table->text('street_address')->nullable()->after('lga');
            $table->string('gps_coordinates')->nullable()->after('street_address');
            $table->string('whatsapp_number')->nullable()->after('contact');
            $table->string('secondary_phone')->nullable()->after('whatsapp_number');
            $table->string('email')->nullable()->after('secondary_phone');
            $table->string('preferred_contact_method')->default('phone')->after('email');
            $table->json('operating_hours')->nullable()->after('preferred_contact_method');
            $table->json('operating_flags')->nullable()->after('operating_hours');
            $table->integer('experience_years')->nullable()->after('operating_flags');
            $table->text('about_business')->nullable()->after('experience_years');
            $table->text('mission')->nullable()->after('about_business');
            $table->string('service_radius')->nullable()->after('mission');
            $table->json('service_coverage')->nullable()->after('service_radius');
            $table->json('social_presence')->nullable()->after('service_coverage');
            $table->integer('profile_completion')->default(0)->after('social_presence');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn([
                'business_types',
                'specializations',
                'lga',
                'street_address',
                'gps_coordinates',
                'whatsapp_number',
                'secondary_phone',
                'email',
                'preferred_contact_method',
                'operating_hours',
                'operating_flags',
                'experience_years',
                'about_business',
                'mission',
                'service_radius',
                'service_coverage',
                'social_presence',
                'profile_completion',
            ]);
        });
    }
};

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
            $table->string('location_status')->default('unverified')->after('verification_status');
            $table->string('location_verification_method')->nullable()->after('location_status');
            $table->string('location_proof_path')->nullable()->after('location_verification_method');
            $table->string('cac_document_path')->nullable()->after('location_proof_path');
            $table->string('business_reg_status')->default('unverified')->after('cac_document_path');
            $table->string('supporting_business_document_path')->nullable()->after('business_reg_status');
            
            // Rejection reasons & internal admin notes
            $table->text('location_rejection_reason')->nullable()->after('location_proof_path');
            $table->text('business_reg_rejection_reason')->nullable()->after('supporting_business_document_path');
            $table->text('admin_notes')->nullable()->after('business_reg_rejection_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn([
                'location_status',
                'location_verification_method',
                'location_proof_path',
                'location_rejection_reason',
                'cac_document_path',
                'business_reg_status',
                'supporting_business_document_path',
                'business_reg_rejection_reason',
                'admin_notes',
            ]);
        });
    }
};

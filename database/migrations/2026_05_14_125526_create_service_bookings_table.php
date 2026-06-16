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
        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The customer
            $table->foreignId('listing_id')->constrained()->onDelete('cascade'); // The service
            $table->foreignId('store_id')->constrained()->onDelete('cascade'); // The provider
            
            $table->date('booking_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            
            $table->decimal('total_price', 12, 2);
            $table->string('status')->default('pending'); // pending, confirmed, in_progress, completed, cancelled, disputed
            
            $table->text('notes')->nullable();
            $table->json('meta')->nullable(); // For additional service-specific data
            
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_bookings');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('price', 15, 2);
            $table->string('status')->default('pending');
            $table->json('details')->nullable();
            $table->timestamps();
            
            $table->unique(['quote_request_id', 'vendor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_responses');
    }
};

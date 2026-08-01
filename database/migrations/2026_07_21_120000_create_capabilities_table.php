<?php

/*
----------------------------------
SETP Phase 3
Purpose
Introduces capability system.
Blueprint Reference
Phase 3
Rollback
migrate:rollback
----------------------------------
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capabilities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g. 'business', 'installer'
            $table->string('version')->default('v1'); // e.g. 'v1'
            $table->string('label'); // e.g. 'Product Seller'
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capabilities');
    }
};

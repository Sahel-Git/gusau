<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Creates capability_audit_logs table.
Every capability grant, revocation, suspension, or renewal
is permanently recorded here.
Blueprint Reference
Phase 4 — Section 23
Rollback
migrate:rollback
Status
Production Safe — Additive only
Approved By
SETP Blueprint
----------------------------------
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capability_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('capability_name');   // Snapshot — never join for this
            $table->string('capability_version')->default('v1');
            $table->enum('action', ['granted', 'revoked', 'expired', 'suspended', 'renewed']);
            $table->string('old_state')->nullable(); // 'none', 'active', 'suspended'
            $table->string('new_state');
            $table->text('reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('performed_at')->useCurrent();
            $table->timestamps();

            $table->index(['member_id', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capability_audit_logs');
    }
};

<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Eloquent model for the capability_audit_logs table.
Provides a permanent, immutable record of every capability
state change in the ecosystem.
Blueprint Reference
Phase 4 — Section 23
Rollback
Delete this file. Drop capability_audit_logs table.
----------------------------------
*/

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapabilityAuditLog extends Model
{
    protected $fillable = [
        'member_id',
        'admin_id',
        'capability_name',
        'capability_version',
        'action',
        'old_state',
        'new_state',
        'reason',
        'ip_address',
        'performed_at',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
    ];

    /**
     * The member whose capability changed.
     */
    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    /**
     * The admin who performed the action.
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}

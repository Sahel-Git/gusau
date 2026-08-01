<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Eloquent model for the capabilities table.
Represents a named, versioned permission capability
that can be assigned to members via member_capabilities.
Blueprint Reference
Phase 4
Rollback
Delete this file. Drop capabilities table.
----------------------------------
*/

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capability extends Model
{
    protected $fillable = [
        'name',      // lowercase snake_case only (e.g. 'business', 'installer')
        'version',   // e.g. 'v1'
        'label',     // Human-readable (e.g. 'Business Workspace')
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * All members who hold this capability.
     */
    public function members()
    {
        return $this->belongsToMany(
            User::class,
            'member_capabilities',
            'capability_id',
            'user_id'
        )->withPivot(['is_active', 'granted_at', 'granted_by'])
         ->withTimestamps();
    }

    /**
     * Scope to only active capabilities.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

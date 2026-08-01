<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Injects the Single Member Identity Engine into the User model.
Adds HasCapabilities trait and capabilities() relationship.
Bridges isVendor() to the Compatibility Layer.
Blueprint Reference
Phase 4
Rollback
Remove 'use HasCapabilities', remove capabilities() method, revert isVendor().
----------------------------------
*/

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use App\Traits\HasWallet;
use App\Traits\HasCapabilities;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasWallet, HasCapabilities;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
        'role',
        'last_workspace',
        'vendor_type',
        'status',
        'last_login_at',
        'wallet_balance',
        'customer_type',
        'primary_interest',
        'state',
        'lga',
        'terms_accepted_at',
        'onboarding_completed_at',
        // MVP TRANSITIONAL — see migration 2026_07_20_105403 for removal note
        'activation_seen_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'onboarding_completed_at' => 'datetime',
            // MVP TRANSITIONAL — see migration 2026_07_20_105403 for removal note
            'activation_seen_at' => 'datetime',
            'customer_type' => 'array',
            'primary_interest' => 'array',
        ];
    }

    /**
     * Interact with the user's first name.
     */
    protected function firstName(): Attribute
    {
        return Attribute::make(
            set: fn (string $value, array $attributes) => [
                'first_name' => $value,
                'name' => trim($value . ' ' . ($attributes['last_name'] ?? '')),
            ],
        );
    }

    /**
     * Interact with the user's last name.
     */
    protected function lastName(): Attribute
    {
        return Attribute::make(
            set: fn (string $value, array $attributes) => [
                'last_name' => $value,
                'name' => trim(($attributes['first_name'] ?? '') . ' ' . $value),
            ],
        );
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    /**
     * Check if user is a standard user
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if user is suspended
     */
    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    /**
     * Check if user is a vendor.
     *
     * SETP Phase 4 — Compatibility Bridge.
     * When legacy_role_fallback_enabled is true (the default during migration),
     * this method grants vendor access if the legacy role column OR the new
     * Business capability is present. This ensures zero disruption to all
     * existing vendors, policies, middleware, and Blade directives.
     *
     * When legacy_role_fallback_enabled is false (Phase 7+), access is
     * determined exclusively by the capability system.
     */
    public function isVendor(): bool
    {
        if (config('features.legacy_role_fallback_enabled', true)) {
            return $this->role === 'vendor' || $this->hasCapability(\App\Constants\CapabilityName::BUSINESS);
        }

        return $this->hasCapability(\App\Constants\CapabilityName::BUSINESS);
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a product seller
     */
    public function isProductSeller(): bool
    {
        return $this->isVendor() && $this->vendor_type === 'product_seller';
    }

    /**
     * Check if user is a service provider
     */
    public function isServiceProvider(): bool
    {
        return $this->isVendor() && $this->vendor_type === 'service_provider';
    }

    /**
     * Get all capabilities belonging to this member.
     *
     * SETP Phase 4 — SMIA Relationship.
     * Resolves via the member_capabilities pivot table.
     * Note: Business capability != Store. A member may have the Business
     * capability and own multiple stores, branches, or service teams.
     */
    public function capabilities()
    {
        return $this->belongsToMany(
            \App\Models\Capability::class,
            'member_capabilities',
            'user_id',
            'capability_id'
        )->withPivot(['is_active', 'granted_at', 'granted_by'])
         ->withTimestamps();
    }

    /**
     * Get the store belonging to the vendor
     */
    public function store()
    {
        return $this->hasOne(Store::class);
    }

    /**
     * Get the listings belonging to the vendor (through store)
     */
    public function listings()
    {
        return $this->hasManyThrough(Listing::class, Store::class);
    }
}

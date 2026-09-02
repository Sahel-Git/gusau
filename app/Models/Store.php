<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Store extends Model
{
    use HasFactory;

    /**
     * @deprecated The is_active column is deprecated in favor of the status column.
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'bio',
        'logo_path',
        'cover_path',
        'banner_path',
        'bank_name',
        'bank_code',
        'account_number',
        'account_name',
        'recipient_code',
        'city',
        'state',
        'lga',
        'street_address',
        'gps_coordinates',
        'contact',
        'availability_status',
        'status',
        'is_verified',
        'verification_status',
        'business_types',
        'specializations',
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
        'location_status',
        'location_verification_method',
        'location_proof_path',
        'location_rejection_reason',
        'cac_document_path',
        'business_reg_status',
        'supporting_business_document_path',
        'business_reg_rejection_reason',
        'admin_notes',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'business_types' => 'array',
        'specializations' => 'array',
        'operating_hours' => 'array',
        'operating_flags' => 'array',
        'service_coverage' => 'array',
        'social_presence' => 'array',
    ];

    protected static function booted()
    {
        static::saving(function (Store $store) {
            $service = new \App\Services\BusinessProfileService();
            $store->profile_completion = $service->calculateCompletion($store);
        });
    }

    // Strict constants for availability states
    public const AVAILABILITY_AVAILABLE_NOW = 'available_now';
    public const AVAILABILITY_AVAILABLE_TODAY = 'available_today';
    public const AVAILABILITY_BUSY = 'busy';
    public const AVAILABILITY_OFFLINE = 'offline';

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Lightweight accessor for the store logo URL.
     */
    public function getLogoUrlAttribute()
    {
        return get_image_url($this->getAttribute('logo_path'), 'store');
    }

    /**
     * Lightweight accessor for the store cover image URL.
     */
    public function getCoverUrlAttribute()
    {
        return get_image_url($this->getAttribute('cover_path'), 'cover');
    }

    /**
     * Lightweight accessor for the store banner image URL.
     */
    public function getBannerUrlAttribute()
    {
        return get_image_url($this->getAttribute('banner_path'), 'cover');
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    // --- Provider Foundation Scopes & Methods ---

    public function isAvailable()
    {
        return in_array($this->availability_status, [
            self::AVAILABILITY_AVAILABLE_NOW,
            self::AVAILABILITY_AVAILABLE_TODAY
        ]);
    }

    public function scopeAvailable($query)
    {
        return $query->whereIn('availability_status', [
            self::AVAILABILITY_AVAILABLE_NOW,
            self::AVAILABILITY_AVAILABLE_TODAY
        ]);
    }

    public function scopeInLocation($query, $city, $state = null)
    {
        $query->where('city', $city);
        if ($state) {
            $query->where('state', $state);
        }
        return $query;
    }

    public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }

        $searchTerm = '%' . $term . '%';
        
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', $searchTerm)
              ->orWhere('bio', 'like', $searchTerm)
              ->orWhere('city', 'like', $searchTerm)
              ->orWhere('state', 'like', $searchTerm);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}

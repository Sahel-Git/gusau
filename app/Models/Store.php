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
        'city',
        'state',
        'availability_status',
        'status',
        'is_verified',
        'verification_status',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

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

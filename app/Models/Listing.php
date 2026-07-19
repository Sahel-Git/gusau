<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id', 
        'category_id', 
        'type', 
        'title', 
        'slug', 
        'description', 
        'price', 
        'stock', 
        'condition',
        'warranty',
        'status', 
        'images',
        'video_url',
        'technical_specifications',
        'service_area', 
        'city', 
        'state', 
        'radius_km', 
        'availability', 
        'rating_avg', 
        'reviews_count', 
        'response_time',
        'is_verified',
        'verification_data'
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'type' => 'string',
        'technical_specifications' => 'array',
        'availability' => 'array',
        'rating_avg' => 'float',
        'radius_km' => 'integer',
        'reviews_count' => 'integer',
        'is_verified' => 'boolean',
        'verification_data' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Lightweight accessor for the primary image URL.
     */
    public function getPrimaryImageUrlAttribute()
    {
        // Use the images array safely without triggering extra queries
        $images = $this->getAttribute('images');
        return get_image_url($images, $this->type ?? 'product');
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
    public function vendor()
    {
        // Helpful alias to get the underlying user
        return $this->hasOneThrough(User::class, Store::class, 'id', 'id', 'store_id', 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(ServiceBooking::class);
    }

    public function reviews()
    {
        return $this->hasMany(ServiceReview::class);
    }

    public function getDynamicRatingAvgAttribute()
    {
        return $this->reviews()->where('is_visible', true)->avg('rating') ?: 0;
    }

    public function getDynamicReviewsCountAttribute()
    {
        return $this->reviews()->where('is_visible', true)->count();
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($listing) {
            if ($listing->category_id) {
                $category = Category::find($listing->category_id);
                if ($category && $category->type !== $listing->type) {
                    throw new \Exception("Listing type ({$listing->type}) must match category type ({$category->type}).");
                }
            }
        });
    }

    public function isProduct(): bool
    {
        return $this->type === 'product';
    }

    public function isService(): bool
    {
        return $this->type === 'service';
    }

    public function scopeProducts($query)
    {
        return $query->where('type', 'product');
    }

    public function scopeServices($query)
    {
        return $query->where('type', 'service');
    }

    public function scopePubliclyVisible($query)
    {
        return $query->where('status', 'approved')
                     ->whereHas('store', function ($q) {
                         $q->active();
                     });
    }

    public function hasStock(): bool
    {
        return $this->isProduct() && $this->stock !== null && $this->stock > 0;
    }

    public function isVerified(): bool
    {
        return $this->is_verified || ($this->store && $this->store->is_verified);
    }

    // --- Unified Discovery Foundation ---

    protected ?\Illuminate\Support\Collection $resolvedSpecsCache = null;

    public function resolvedSpecifications(): \Illuminate\Support\Collection
    {
        if ($this->resolvedSpecsCache !== null) {
            return $this->resolvedSpecsCache;
        }

        if (!$this->category) {
            return collect();
        }

        $schema = $this->category->getAttributeSchema(); // now returns native array
        $specs = $this->technical_specifications ?? [];
        $resolved = [];

        foreach ($specs as $key => $value) {
            if ($value === null || $value === '') continue;

            $matchedAttr = $schema[$key] ?? null;

            // Graceful fallback for legacy '-slug' keys
            if (!$matchedAttr) {
                foreach ($schema as $attrSlug => $attr) {
                    if (str_ends_with($key, '-' . $attrSlug)) {
                        $matchedAttr = $attr;
                        break;
                    }
                }
            }

            if ($matchedAttr) {
                if (is_array($value) && empty(array_filter($value))) continue;
                
                $formattedValue = is_array($value) ? implode(', ', $value) : $value;
                if ($matchedAttr['type'] === 'boolean') {
                    $formattedValue = ($value == 1 || strtolower((string)$value) === 'yes' || strtolower((string)$value) === 'true') ? 'Yes' : 'No';
                }

                $resolved[] = [
                    'slug' => $matchedAttr['slug'],
                    'label' => $matchedAttr['label'],
                    'value' => $formattedValue,
                    'unit' => $matchedAttr['unit'] ?? null,
                    'show_on_card' => $matchedAttr['show_on_card'],
                    'sort_order' => $matchedAttr['sort_order'],
                    'group' => $matchedAttr['group'],
                ];
            }
        }

        usort($resolved, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);
        $this->resolvedSpecsCache = collect($resolved);
        return $this->resolvedSpecsCache;
    }

    public function getCardBadges(int $limit = 3): array
    {
        $resolved = $this->resolvedSpecifications()->toArray();
        $badges = array_filter($resolved, fn($spec) => !empty($spec['show_on_card']));
        
        $formatted = [];
        foreach ($badges as $b) {
            $formatted[] = $b['value'] . (!empty($b['unit']) ? ' ' . $b['unit'] : '');
        }

        $sliced = array_slice($formatted, 0, $limit);
        
        return [
            'badges' => $sliced,
            'remaining' => max(0, count($resolved) - count($sliced))
        ];
    }

    public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }

        $searchTerm = '%' . $term . '%';
        
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('title', 'like', $searchTerm)
              ->orWhere('description', 'like', $searchTerm)
              ->orWhereHas('category', function ($catQuery) use ($searchTerm) {
                  $catQuery->where('name', 'like', $searchTerm);
              })
              ->orWhereHas('store', function ($storeQuery) use ($searchTerm) {
                  $storeQuery->where('name', 'like', $searchTerm);
              });
        });
    }
}

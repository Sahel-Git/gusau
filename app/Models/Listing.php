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

    public const CATEGORY_DISPLAY_MAP = [
        'solar-panels' => [
            'solar-panels-brand' => 'Brand',
            'solar-panels-model' => 'Model',
            'solar-panels-wattage' => 'Wattage',
            'solar-panels-cell-type' => 'Cell Type',
            'solar-panels-module-efficiency' => 'Efficiency',
            'solar-panels-open-circuit-voltage' => 'Voc',
            'solar-panels-maximum-power-voltage' => 'Vmp',
        ],
        'batteries' => [
            'batteries-brand' => 'Brand',
            'batteries-model' => 'Model',
            'batteries-chemistry' => 'Chemistry',
            'batteries-voltage' => 'Voltage',
            'batteries-capacity' => 'Capacity',
            'batteries-cycle-life' => 'Cycle Life',
        ],
        'inverters' => [
            'inverters-brand' => 'Brand',
            'inverters-model' => 'Model',
            'inverters-rated-output-power' => 'Output Power',
            'inverters-phase' => 'Phase',
            'inverters-wave-type' => 'Wave Type',
            'inverters-mppt' => 'MPPT',
        ],
        'charge-controllers' => [
            'charge-controllers-brand' => 'Brand',
            'charge-controllers-controller-type' => 'Controller Type',
            'charge-controllers-current-rating' => 'Current',
            'charge-controllers-voltage' => 'Voltage',
        ],
        'installation' => [
            'installation-installation-type' => 'Installation Type',
            'installation-system-size' => 'System Size',
            'installation-roof-type' => 'Roof Type',
            'installation-warranty-period' => 'Warranty Period',
        ]
    ];

    public function getCardBadges(): array
    {
        $specs = $this->technical_specifications ?? [];
        $badges = [];

        if ($this->isProduct()) {
            $catSlug = $this->category->slug ?? '';
            $parentSlug = $this->category->parent->slug ?? '';

            if ($catSlug === 'solar-panels' || $parentSlug === 'solar-panels') {
                $wattage = $specs['solar-panels-wattage'] ?? null;
                $cellType = $specs['solar-panels-cell-type'] ?? null;
                
                if ($wattage) {
                    $badges[] = str_ends_with(strtolower($wattage), 'w') ? $wattage : $wattage . 'W';
                }
                if ($cellType) {
                    $badges[] = str_contains(strtolower($cellType), 'mono') ? 'Mono' : ($cellType === 'Polycrystalline' ? 'Poly' : $cellType);
                }
            } elseif ($catSlug === 'batteries' || $parentSlug === 'batteries') {
                $chemistry = $specs['batteries-chemistry'] ?? null;
                $voltage = $specs['batteries-voltage'] ?? null;
                $capacity = $specs['batteries-capacity'] ?? null;
                
                if ($chemistry) {
                    if (str_contains(strtolower($chemistry), 'lithium')) {
                        $badges[] = 'Lithium';
                    } else {
                        $badges[] = $chemistry;
                    }
                }
                if ($voltage && $capacity) {
                    $badges[] = (str_ends_with(strtolower($voltage), 'v') ? $voltage : $voltage . 'V') . ' • ' . (str_ends_with(strtolower($capacity), 'ah') ? $capacity : $capacity . 'Ah');
                } elseif ($voltage) {
                    $badges[] = str_ends_with(strtolower($voltage), 'v') ? $voltage : $voltage . 'V';
                } elseif ($capacity) {
                    $badges[] = str_ends_with(strtolower($capacity), 'ah') ? $capacity : $capacity . 'Ah';
                }
            } elseif ($catSlug === 'inverters' || $parentSlug === 'inverters') {
                $power = $specs['inverters-rated-output-power'] ?? null;
                $mppt = $specs['inverters-mppt'] ?? null;
                $waveType = $specs['inverters-wave-type'] ?? null;
                
                if ($power) {
                    $powerVal = (int)$power;
                    if ($powerVal >= 1000) {
                        $badges[] = ($powerVal / 1000) . 'kVA';
                    } else {
                        $badges[] = $power . 'W';
                    }
                }
                if ($mppt === true || $mppt === 'Yes' || $mppt === 1 || $mppt === '1') {
                    $badges[] = 'Hybrid';
                } elseif ($waveType) {
                    $badges[] = $waveType;
                }
            } elseif ($catSlug === 'charge-controllers' || $parentSlug === 'charge-controllers') {
                $type = $specs['charge-controllers-controller-type'] ?? null;
                $current = $specs['charge-controllers-current-rating'] ?? null;
                
                if ($type) {
                    $badges[] = $type;
                }
                if ($current) {
                    $badges[] = str_ends_with(strtolower($current), 'a') ? $current : $current . 'A';
                }
            }
        } elseif ($this->isService()) {
            $catSlug = $this->category->slug ?? '';
            $parentSlug = $this->category->parent->slug ?? '';
            $catName = $this->category->name ?? '';
            
            $pricingModel = $specs['pricing_model'] ?? null;
            $experience = $specs['experience_level'] ?? null;
            $duration = $specs['project_duration'] ?? null;
            
            $isEmergency = strtolower($this->response_time ?? '') === 'within 1 hour' || strtolower($this->response_time ?? '') === 'immediate';

            if (str_contains($catSlug, 'install') || str_contains($parentSlug, 'install')) {
                if ($this->isVerified()) $badges[] = 'Certified Installer';
                if ($experience) $badges[] = $experience;
                if ($this->city) $badges[] = 'Serves ' . $this->city;
                if ($this->response_time) $badges[] = $this->response_time;
            } elseif (str_contains($catSlug, 'maintenance') || str_contains($parentSlug, 'maintenance') || str_contains($catSlug, 'repair') || str_contains($parentSlug, 'repair')) {
                if ($isEmergency) {
                    $badges[] = 'Emergency Service';
                } elseif ($this->response_time) {
                    $badges[] = $this->response_time;
                }
                if ($experience) $badges[] = $experience;
            } elseif (str_contains($catSlug, 'cleaning') || str_contains($parentSlug, 'cleaning')) {
                if ($this->response_time) $badges[] = $this->response_time;
                if ($duration) $badges[] = $duration;
                if ($this->city) $badges[] = 'Serves ' . $this->city;
            } elseif (str_contains($catSlug, 'audit') || str_contains($parentSlug, 'audit') || str_contains($catSlug, 'inspection')) {
                if ($pricingModel === 'Inspection Required') {
                    $badges[] = 'Inspection Required';
                }
                if ($experience) $badges[] = $experience;
            } else {
                // Generic Service Fallback
                $badges[] = $catName;
                if ($pricingModel && $pricingModel !== 'Quote Required') $badges[] = $pricingModel;
                if ($experience) $badges[] = $experience;
                if ($this->response_time) $badges[] = $this->response_time;
            }
        }

        return array_slice($badges, 0, $this->isProduct() ? 2 : 4);
    }

    public function getRemainingSpecsCount(array $badges): int
    {
        $specs = $this->technical_specifications ?? [];
        $totalSpecs = collect($specs)->filter(function($val) {
            return $val !== null && $val !== '';
        })->count();
        
        return max(0, $totalSpecs - count($badges));
    }

    public function getServiceTrustIndicators(): array
    {
        $specs = $this->technical_specifications ?? [];
        return [
            'experience' => $specs['experience_level'] ?? 'Experienced',
            'pricing_model' => $specs['pricing_model'] ?? 'Contact for Pricing',
            'response_time' => $this->response_time ?? 'Fast Reply',
            'coverage' => $this->city ?? 'Local Area',
        ];
    }

    public function displaySpecifications(): array
    {
        $specs = $this->technical_specifications ?? [];
        $catSlug = $this->category->slug ?? '';
        $parentSlug = $this->category->parent->slug ?? '';
        
        $getVal = function ($slug) use ($specs) {
            return $specs[$slug] ?? null;
        };

        $sections = [];

        if ($this->isProduct()) {
            // 1. Product Summary
            $brand = null;
            $model = null;
            $wattage = null;
            $cellType = null;
            
            if ($catSlug === 'solar-panels' || $parentSlug === 'solar-panels') {
                $brand = $getVal('solar-panels-brand');
                $model = $getVal('solar-panels-model');
                $wattage = $getVal('solar-panels-wattage');
                $cellType = $getVal('solar-panels-cell-type');
            } elseif ($catSlug === 'batteries' || $parentSlug === 'batteries') {
                $brand = $getVal('batteries-brand');
                $model = $getVal('batteries-model');
            } elseif ($catSlug === 'inverters' || $parentSlug === 'inverters') {
                $brand = $getVal('inverters-brand');
                $model = $getVal('inverters-model');
            } elseif ($catSlug === 'charge-controllers' || $parentSlug === 'charge-controllers') {
                $brand = $getVal('charge-controllers-brand');
            }

            $summary = array_filter([
                'Brand' => $brand,
                'Model' => $model,
                'Wattage' => $wattage ? $wattage . ' W' : null,
                'Cell Type' => $cellType,
            ]);

            if (!empty($summary)) {
                $sections['Product Summary'] = $summary;
            }

            // 2. Electrical Specifications
            $electrical = [];
            if ($catSlug === 'solar-panels' || $parentSlug === 'solar-panels') {
                $efficiency = $getVal('solar-panels-module-efficiency');
                $voc = $getVal('solar-panels-open-circuit-voltage');
                $vmp = $getVal('solar-panels-maximum-power-voltage');
                
                $electrical = array_filter([
                    'Module Efficiency' => $efficiency ? $efficiency . ' %' : null,
                    'Open Circuit Voltage (Voc)' => $voc ? $voc . ' V' : null,
                    'Maximum Power Voltage (Vmp)' => $vmp ? $vmp . ' V' : null,
                ]);
            } elseif ($catSlug === 'batteries' || $parentSlug === 'batteries') {
                $chemistry = $getVal('batteries-chemistry');
                $voltage = $getVal('batteries-voltage');
                $capacity = $getVal('batteries-capacity');
                $cycleLife = $getVal('batteries-cycle-life');

                $electrical = array_filter([
                    'Chemistry' => $chemistry,
                    'Voltage' => $voltage ? $voltage . ' V' : null,
                    'Capacity' => $capacity ? $capacity . ' Ah' : null,
                    'Cycle Life' => $cycleLife ? $cycleLife . ' Cycles' : null,
                ]);
            } elseif ($catSlug === 'inverters' || $parentSlug === 'inverters') {
                $power = $getVal('inverters-rated-output-power');
                $inputVolt = $getVal('inverters-input-voltage');
                $outputVolt = $getVal('inverters-output-voltage');
                $phase = $getVal('inverters-phase');
                $mppt = $getVal('inverters-mppt');
                $waveType = $getVal('inverters-wave-type');

                $electrical = array_filter([
                    'Rated Output Power' => $power ? $power . ' W' : null,
                    'Input Voltage' => $inputVolt ? $inputVolt . ' V' : null,
                    'Output Voltage' => $outputVolt ? $outputVolt . ' V' : null,
                    'Phase' => $phase,
                    'MPPT Support' => ($mppt === true || $mppt === 1 || $mppt === 'Yes') ? 'Yes' : null,
                    'Wave Type' => $waveType,
                ]);
            } elseif ($catSlug === 'charge-controllers' || $parentSlug === 'charge-controllers') {
                $type = $getVal('charge-controllers-controller-type');
                $current = $getVal('charge-controllers-current-rating');
                $voltage = $getVal('charge-controllers-voltage');

                $electrical = array_filter([
                    'Controller Type' => $type,
                    'Current Rating' => $current ? $current . ' A' : null,
                    'Supported Voltages' => $voltage,
                ]);
            }

            if (!empty($electrical)) {
                $sections['Electrical Specifications'] = $electrical;
            }

            // 3. Commercial Information
            $sections['Commercial Information'] = array_filter([
                'Condition' => $this->condition ?? 'N/A',
                'Warranty' => $this->warranty && $this->warranty !== 'No Warranty' ? $this->warranty : 'No Warranty',
                'Availability' => $this->stock > 0 ? 'In Stock (' . $this->stock . ' units)' : 'Out of Stock',
            ]);
        }

        return $sections;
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

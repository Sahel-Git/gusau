<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'parent_id',
        'type',
        'status',
        'is_featured',
        'icon',
        'sort_order',
        'meta_title',
        'meta_description',
        'views_count',
        'weekly_views',
        'monthly_views',
        'completed_orders_count',
        'popularity_score',
        'last_activity_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($category) {
            \Illuminate\Support\Facades\Cache::forget("category_{$category->id}_schema");
            if ($category->parent_id) {
                \Illuminate\Support\Facades\Cache::forget("category_{$category->parent_id}_schema");
            }
            
            // Invalidate children since their schema includes the parent's attributes
            foreach ($category->children()->pluck('id') as $childId) {
                \Illuminate\Support\Facades\Cache::forget("category_{$childId}_schema");
            }
        });

        static::saving(function ($category) {
            if ($category->id && $category->parent_id == $category->id) {
                throw new \Exception('A category cannot be its own parent.');
            }

            if ($category->parent_id) {
                $parent = Category::find($category->parent_id);
                if ($parent && $parent->type !== $category->type) {
                    throw new \Exception("Category type ({$category->type}) must match parent type ({$parent->type}).");
                }
            }
        });

        static::deleting(function ($category) {
            if ($category->listings()->exists()) {
                throw new \Exception("Cannot delete category '{$category->name}' because it contains listings.");
            }
            if ($category->children()->exists()) {
                throw new \Exception("Cannot delete category '{$category->name}' because it contains subcategories.");
            }
        });

        static::forceDeleted(function ($category) {
            if ($category->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($category->image_path);
            }
        });
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'category_attribute')
                    ->withPivot('sort_order')
                    ->withTimestamps();
    }

    public function getAttributeSchema(): array
    {
        return \Illuminate\Support\Facades\Cache::remember("category_{$this->id}_schema", now()->addDay(), function () {
            $attributes = collect();
            
            if ($this->parent_id) {
                $parent = self::find($this->parent_id);
                if ($parent) {
                    $attributes = $attributes->concat($parent->attributes()->where('is_active', true)->get());
                }
            }
            
            $attributes = $attributes->concat($this->attributes()->where('is_active', true)->get());

            return $attributes->unique('id')->mapWithKeys(function ($attr) {
                $sortOrder = $attr->pivot->sort_order ?? $attr->sort_order ?? 99;
                return [$attr->slug => [
                    'id' => $attr->id,
                    'slug' => $attr->slug,
                    'label' => $attr->name,
                    'unit' => $attr->unit,
                    'type' => $attr->type,
                    'options' => $attr->options,
                    'is_required' => $attr->is_required,
                    'is_filterable' => $attr->is_filterable,
                    'is_active' => $attr->is_active,
                    'help_text' => $attr->help_text,
                    // Rely only on metadata that exists, fallback to sort order for card visibility
                    'show_on_card' => $sortOrder < 10,
                    'sort_order' => $sortOrder,
                    'group' => 'Technical Specifications', // Gracefully degrade generic group
                ]];
            })->sortBy('sort_order')->toArray();
        });
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isFeatured()
    {
        return $this->is_featured;
    }

    public function isProduct()
    {
        return $this->type === 'product';
    }

    public function isService()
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

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeTrending($query)
    {
        return $query->where('categories.status', 'active')
                     ->orderByDesc('categories.popularity_score');
    }

    public function scopePopular($query)
    {
        return $query->where('categories.status', 'active')
                     ->orderByDesc('categories.views_count');
    }

    public function scopeRecentlyActive($query)
    {
        return $query->where('categories.status', 'active')
                     ->orderByDesc('categories.last_activity_at');
    }

    public function scopeRecommended($query)
    {
        return $query;
    }

    // --- Unified Discovery Foundation ---

    public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }

        $searchTerm = '%' . $term . '%';
        
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', $searchTerm)
              ->orWhere('description', 'like', $searchTerm);
        });
    }

    public function incrementViews()
    {
        // Safe lightweight counters
        $this->increment('views_count');
        $this->increment('weekly_views');
        $this->increment('monthly_views');
        $this->refreshActivity();
    }

    public function updatePopularityScore()
    {
        // Scheduled calculation only, NOT triggered dynamically on visits
        $score = ($this->views_count * 1)
               + ($this->completed_orders_count * 5)
               + ($this->listings()->where('listings.status', 'approved')->count() * 3);
               
        $this->update(['popularity_score' => $score]);
    }

    public function refreshActivity()
    {
        $this->update(['last_activity_at' => now()]);
    }
}

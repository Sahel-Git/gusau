<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'unit',
        'help_text',
        'options',
        'is_required',
        'is_filterable',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'is_filterable' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($attribute) {
            foreach ($attribute->categories as $category) {
                \Illuminate\Support\Facades\Cache::forget("category_{$category->id}_schema");
            }
        });

        static::updating(function ($attribute) {
            if ($attribute->isDirty('slug')) {
                throw new \Exception('Attribute slugs are immutable identifiers and cannot be changed.');
            }
        });

        static::deleting(function ($attribute) {
            // Sprint 3.2B will enforce checking listings here.
            // As a permanent governance rule, attributes should be deactivated, not deleted.
            if ($attribute->is_active) {
                throw new \Exception('Active attributes cannot be deleted. Deactivate them first to preserve historical listing specifications.');
            }
        });
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_attribute')
                    ->withPivot('sort_order')
                    ->withTimestamps();
    }
}

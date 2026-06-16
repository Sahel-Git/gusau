<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaqCategory extends Model
{
    protected $fillable = [
        'name',
        'name_ha',
        'slug',
        'sort_order',
        'is_active',
    ];

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }
}

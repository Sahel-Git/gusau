<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'title_ha',
        'content_ha',
        'meta_title',
        'meta_description',
        'status',
    ];
}

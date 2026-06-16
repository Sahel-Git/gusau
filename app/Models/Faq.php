<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'faq_category_id',
        'question',
        'answer',
        'question_ha',
        'answer_ha',
        'sort_order',
        'is_active',
    ];

    public function faqCategory()
    {
        return $this->belongsTo(FaqCategory::class);
    }
}

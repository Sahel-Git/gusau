<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecentlyViewedListing extends Model
{
    protected $fillable = ['user_id', 'session_id', 'listing_id', 'viewed_at'];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }
}

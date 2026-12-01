<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketplaceReview extends Model
{
    protected $guarded = [];

    protected $casts = [
        'rating' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    protected $guarded = [];

    protected $casts = [
        'flash_price' => 'integer',
        'quota' => 'integer',
        'sold' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->whereColumn('sold', '<', 'quota');
    }

    public function getRemainingAttribute(): int
    {
        return max(0, (int) $this->quota - (int) $this->sold);
    }

    public function getDiscountPercentAttribute(): int
    {
        $normal = (int) ($this->product->price ?? 0);
        if ($normal <= 0 || $this->flash_price >= $normal) return 0;
        return (int) round((1 - $this->flash_price / $normal) * 100);
    }

    public function getProgressAttribute(): int
    {
        $quota = max(1, (int) $this->quota);
        return (int) min(100, round((int) $this->sold / $quota * 100));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'value' => 'integer',
        'min_purchase' => 'integer',
        'quota' => 'integer',
        'used_count' => 'integer',
    ];

    public function claims() { return $this->hasMany(CouponClaim::class); }

    public function scopeUsable($q)
    {
        return $q->where('is_active', true)
            ->where(function ($w) {
                $w->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->whereColumn('used_count', '<', 'quota');
    }

    /** Diskon produk dihitung dari subtotal (belum termasuk ongkir). */
    public function discountFor(int $subtotal): int
    {
        if ($this->type === 'shipping' || $subtotal < (int) $this->min_purchase) return 0;

        $raw = $this->type === 'percent'
            ? (int) round($subtotal * ((int) $this->value / 100))
            : (int) $this->value;

        return (int) min($subtotal, max(0, $raw));
    }

    /** Diskon ongkir: value = persen ongkir yang dipotong (100 = gratis ongkir). */
    public function shippingDiscountFor(int $shippingTotal): int
    {
        if ($this->type !== 'shipping' || $shippingTotal <= 0) return 0;

        $percent = min(100, max(0, (int) $this->value));
        return (int) min($shippingTotal, round($shippingTotal * $percent / 100));
    }

    public function getRemainingAttribute(): int
    {
        return max(0, (int) $this->quota - (int) $this->used_count);
    }

    public function getLabelAttribute(): string
    {
        return match ($this->type) {
            'percent' => (int) $this->value . '% OFF',
            'shipping' => (int) $this->value >= 100 ? 'Gratis ongkir' : (int) $this->value . '% ongkir',
            default => 'Potongan ' . rupiah($this->value),
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouponClaim extends Model
{
    protected $guarded = [];

    protected $casts = [
        'claimed_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function coupon() { return $this->belongsTo(Coupon::class); }
    public function order() { return $this->belongsTo(Order::class); }
}

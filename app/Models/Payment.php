<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];
    protected $casts = [
        'paid_at' => 'datetime',
        'gross_amount' => 'integer',
        'discount_amount' => 'integer',
        'shipping_discount_amount' => 'integer',
    ];
    public function user() { return $this->belongsTo(User::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function notifications() { return $this->hasMany(PaymentNotification::class); }
}

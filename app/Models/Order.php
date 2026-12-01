<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** Status pesanan yang boleh diulas pembeli. */
    public const REVIEWABLE_STATUSES = ['paid', 'processing', 'shipped', 'completed'];

    /** Tab halaman pesanan → status database yang sudah ada. */
    public const STATUS_GROUPS = [
        'all' => null,
        'waiting_payment' => ['waiting_payment'],
        'dikemas' => ['paid', 'processing'],
        'dikirim' => ['shipped'],
        'perlu_dinilai' => ['completed'],
        'pengembalian' => ['disputed'],
    ];

    public const STATUS_LABELS = [
        'waiting_payment' => 'Belum Bayar',
        'paid' => 'Dibayar',
        'processing' => 'Dikemas',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'disputed' => 'Pengembalian',
    ];

    protected $guarded = [];
    public function payment() { return $this->belongsTo(Payment::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function shipment() { return $this->hasOne(Shipment::class); }
    public function commission() { return $this->hasOne(Commission::class); }
    public function dispute() { return $this->hasOne(Dispute::class); }
    public function events() { return $this->hasMany(OrderEvent::class)->latest(); }
}

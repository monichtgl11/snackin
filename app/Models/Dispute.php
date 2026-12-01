<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    protected $guarded = [];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function store() { return $this->belongsTo(Store::class); }

    public function getEvidenceUrlAttribute(): ?string
    {
        return $this->evidence ? asset('storage/' . $this->evidence) : null;
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->status === 'open';
    }
}

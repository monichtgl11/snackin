<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_support' => 'boolean',
    ];

    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function admin() { return $this->belongsTo(User::class, 'admin_id'); }
    public function store() { return $this->belongsTo(Store::class); }
    public function messages() { return $this->hasMany(Message::class); }
    public function latestMessage() { return $this->hasOne(Message::class)->latestOfMany(); }

    public function scopeForUser($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }
        if ($user->isSeller()) {
            return $query->where(function ($q) use ($user) {
                $q->where('seller_id', $user->id)->orWhere('buyer_id', $user->id);
            });
        }
        return $query->where('buyer_id', $user->id);
    }

    public function isParticipant(User $user): bool
    {
        if ($user->isAdmin()) return true;
        return $this->buyer_id === $user->id
            || $this->seller_id === $user->id
            || $this->admin_id === $user->id;
    }

    public function titleFor(User $user): string
    {
        if ($this->is_support) return 'Bantuan Snackin';
        if ($user->isSeller()) return $this->buyer?->name ?? 'Pembeli';
        return $this->store?->name ?? $this->seller?->name ?? 'Toko Snackin';
    }
}

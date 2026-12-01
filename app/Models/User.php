<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'is_active'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function store() { return $this->hasOne(Store::class); }
    public function cart() { return $this->hasOne(Cart::class); }
    public function addresses() { return $this->hasMany(UserAddress::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function disputes() { return $this->hasMany(Dispute::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function inboxNotifications() { return $this->hasMany(Notification::class); }
    public function conversationsAsBuyer() { return $this->hasMany(Conversation::class, 'buyer_id'); }
    public function conversationsAsSeller() { return $this->hasMany(Conversation::class, 'seller_id'); }
    public function messages() { return $this->hasMany(Message::class); }
    public function couponClaims() { return $this->hasMany(CouponClaim::class); }
    public function visionSearches() { return $this->hasMany(VisionSearch::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isSeller(): bool { return $this->role === 'seller'; }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $guarded = [];

    protected $casts = ['is_official' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function products() { return $this->hasMany(Product::class); }
    public function featuredProduct()
    {
        return $this->hasOne(Product::class)->where('is_active', true)
            ->orderByDesc('sold_count')->orderByDesc('id');
    }
    public function orders() { return $this->hasMany(Order::class); }
    public function disputes() { return $this->hasMany(Dispute::class); }
    public function categories() { return $this->belongsToMany(Category::class, "store_categories"); }
    public function getRouteKeyName() { return "slug"; }
    public function getLogoUrlAttribute() { return $this->logo ? asset("storage/".$this->logo) : null; }
}

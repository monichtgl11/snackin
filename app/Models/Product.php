<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected $casts = ["is_active" => "boolean", "flavors" => "array"];
    public function store() { return $this->belongsTo(Store::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class)->orderBy("sort"); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function getRouteKeyName() { return "slug"; }
    public function getImageUrlAttribute() {
        $img = $this->images->first();
        return $img ? asset("storage/".$img->path) : null;
    }
}

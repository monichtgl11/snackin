<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisionSearch extends Model
{
    protected $guarded = [];

    protected $casts = [
        'confidence' => 'decimal:2',
        'results' => 'array',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function matchedProduct() { return $this->belongsTo(Product::class, 'matched_product_id'); }
}

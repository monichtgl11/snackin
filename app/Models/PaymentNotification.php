<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentNotification extends Model
{
    protected $guarded = [];
    protected $casts = ["payload" => "array", "signature_valid" => "boolean"];
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flash_sales', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('flash_price');
            $t->unsignedInteger('quota');
            $t->unsignedInteger('sold')->default(0);
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['is_active', 'starts_at', 'ends_at']);
            $t->unique('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flash_sales');
    }
};

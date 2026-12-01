<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupon_claims', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('coupon_id')->constrained()->cascadeOnDelete();
            $t->timestamp('claimed_at')->useCurrent();
            $t->timestamp('used_at')->nullable();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();

            $t->unique(['user_id', 'coupon_id']);
            $t->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_claims');
    }
};

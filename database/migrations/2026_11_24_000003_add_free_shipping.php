<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Coupon type previously enum('percent','fixed'); needs 'shipping'.
        DB::statement("ALTER TABLE coupons MODIFY type VARCHAR(20) NOT NULL DEFAULT 'percent'");

        Schema::table('payments', function (Blueprint $t) {
            $t->unsignedBigInteger('shipping_discount_amount')->default(0)->after('discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $t) {
            $t->dropColumn('shipping_discount_amount');
        });

        DB::statement("DELETE FROM coupons WHERE type = 'shipping'");
        DB::statement("ALTER TABLE coupons MODIFY type ENUM('percent','fixed') NOT NULL DEFAULT 'percent'");
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $t) {
            $t->unsignedBigInteger('discount_amount')->default(0)->after('gross_amount');
            $t->string('coupon_code')->nullable()->after('discount_amount');
            $t->foreignId('coupon_id')->nullable()->after('coupon_code');
        });

        Schema::table('coupons', function (Blueprint $t) {
            $t->unsignedInteger('used_count')->default(0)->after('quota');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $t) {
            $t->dropColumn('used_count');
        });
        Schema::table('payments', function (Blueprint $t) {
            $t->dropColumn(['coupon_id', 'coupon_code', 'discount_amount']);
        });
    }
};

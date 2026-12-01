<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $t) {
            $t->boolean('is_official')->default(false)->after('rating');
        });

        // Toko yang sudah disetujui sebelum migrasi tetap tampil sebagai Toko Resmi.
        DB::table('stores')->where('status', 'approved')->update(['is_official' => true]);
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $t) {
            $t->dropColumn('is_official');
        });
    }
};

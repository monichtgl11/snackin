<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom status orders awalnya enum MySQL, jadi harus di-alter mentah.
        DB::statement("ALTER TABLE orders MODIFY status ENUM('waiting_payment','paid','processing','shipped','completed','cancelled','disputed') NOT NULL DEFAULT 'waiting_payment'");
    }

    public function down(): void
    {
        $disputed = DB::table('orders')->where('status', 'disputed')->count();
        if ($disputed > 0) {
            throw new RuntimeException('Masih ada pesanan berstatus disputed; selesaikan sengketa sebelum memutar migrasi ini.');
        }

        DB::statement("ALTER TABLE orders MODIFY status ENUM('waiting_payment','paid','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'waiting_payment'");
    }
};

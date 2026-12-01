<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Akun lama (termasuk akun demo seeder) dianggap sudah terverifikasi
        // agar tidak terkunci setelah aturan verifikasi email diaktifkan.
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        // Tidak dirollback: data verifikasi lama tidak bisa dibedakan lagi.
    }
};

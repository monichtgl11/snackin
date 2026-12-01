<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->json('flavors')->nullable()->after('description');
        });

        Schema::table('cart_items', function (Blueprint $t) {
            $t->string('variant', 100)->default('')->after('qty');
        });

        // Tambah indeks baru dulu supaya foreign key cart_id tetap punya indeks
        // saat indeks unik lama dilepas.
        Schema::table('cart_items', function (Blueprint $t) {
            $t->unique(['cart_id', 'product_id', 'variant']);
        });

        Schema::table('cart_items', function (Blueprint $t) {
            $t->dropUnique(['cart_id', 'product_id']);
        });

        Schema::table('order_items', function (Blueprint $t) {
            $t->string('variant', 100)->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $t) {
            $t->unique(['cart_id', 'product_id']);
        });

        Schema::table('cart_items', function (Blueprint $t) {
            $t->dropUnique(['cart_id', 'product_id', 'variant']);
        });

        Schema::table('cart_items', function (Blueprint $t) {
            $t->dropColumn('variant');
        });

        Schema::table('order_items', function (Blueprint $t) {
            $t->dropColumn('variant');
        });

        Schema::table('products', function (Blueprint $t) {
            $t->dropColumn('flavors');
        });
    }
};

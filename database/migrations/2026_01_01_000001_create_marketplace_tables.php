<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('label')->default('Rumah');
            $t->string('recipient');
            $t->string('phone', 30);
            $t->text('address');
            $t->string('city');
            $t->string('postal_code', 10);
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });

        Schema::create('stores', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('logo')->nullable();
            $t->string('banner')->nullable();
            $t->text('address')->nullable();
            $t->string('city')->nullable();
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $t->decimal('rating', 3, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->timestamps();
        });

        Schema::create('store_categories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->unique(['store_id', 'category_id']);
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('stock')->default(0);
            $t->unsignedInteger('sold_count')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['store_id', 'category_id']);
        });

        Schema::create('product_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('carts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('qty')->default(1);
            $t->timestamps();
            $t->unique(['cart_id', 'product_id']);
        });

        Schema::create('wishlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });

        Schema::create('coupons', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->enum('type', ['percent', 'fixed'])->default('percent');
            $t->unsignedBigInteger('value');
            $t->unsignedBigInteger('min_purchase')->default(0);
            $t->unsignedInteger('quota')->default(0);
            $t->timestamp('expires_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // Satu pembayaran utama untuk satu checkout (bisa banyak order/toko)
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('code')->unique(); // dipakai sebagai order_id Midtrans
            $t->unsignedBigInteger('gross_amount')->default(0);
            $t->enum('status', ['pending', 'paid', 'failed', 'expired', 'refunded'])->default('pending');
            $t->string('method')->nullable();
            $t->string('snap_token')->nullable();
            $t->string('transaction_id')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $t->foreignId('store_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->string('order_number')->unique();
            $t->unsignedBigInteger('subtotal');
            $t->unsignedBigInteger('shipping_cost')->default(0);
            $t->unsignedBigInteger('total');
            $t->enum('status', ['waiting_payment', 'paid', 'processing', 'shipped', 'completed', 'cancelled'])->default('waiting_payment');
            $t->string('recipient');
            $t->string('phone', 30);
            $t->text('shipping_address');
            $t->text('note')->nullable();
            $t->timestamps();
            $t->index(['store_id', 'status']);
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_name');
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('qty');
            $t->unsignedBigInteger('subtotal');
            $t->timestamps();
        });

        Schema::create('payment_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('signature_valid')->default(false);
            $t->json('payload');
            $t->timestamps();
        });

        Schema::create('shipments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('courier');
            $t->string('tracking_number');
            $t->string('status')->default('shipped');
            $t->timestamp('shipped_at')->nullable();
            $t->timestamps();
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'product_id', 'order_id']);
        });

        Schema::create('commissions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('store_id')->constrained();
            $t->decimal('rate', 5, 2);
            $t->unsignedBigInteger('amount');
            $t->unsignedBigInteger('seller_earning');
            $t->timestamps();
        });

        Schema::create('banners', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->string('image')->nullable();
            $t->string('link')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('body')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notifications','banners','commissions','reviews','shipments','payment_notifications','order_items','orders','payments','coupons','wishlists','cart_items','carts','product_images','products','store_categories','categories','stores','user_addresses'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

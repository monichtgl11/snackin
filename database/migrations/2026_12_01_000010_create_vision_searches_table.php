<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vision_searches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('image_path');
            $t->string('detected_label')->nullable();
            $t->decimal('confidence', 5, 2)->nullable();
            $t->foreignId('matched_product_id')->nullable()->constrained('products')->nullOnDelete();
            $t->json('results')->nullable();
            $t->string('source')->default('upload');
            $t->timestamps();

            $t->index('detected_label');
            $t->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vision_searches');
    }
};

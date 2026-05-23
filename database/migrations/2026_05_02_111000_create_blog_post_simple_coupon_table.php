<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_post_simple_coupon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->foreignId('simple_coupon_id')->constrained('simple_coupons')->cascadeOnDelete();
            $table->unique(['blog_post_id', 'simple_coupon_id'], 'blog_post_simple_coupon_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_simple_coupon');
    }
};

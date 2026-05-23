<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->boolean('is_sponsored')->default(false)->after('is_featured');
            $table->boolean('show_promotion')->default(true)->after('is_sponsored');
            $table->json('promo_highlights')->nullable()->after('show_promotion');
            $table->unsignedInteger('sort_order')->default(0)->after('promo_highlights');
            $table->foreignId('primary_category_id')->nullable()->after('blog_category_id')
                ->constrained('categories')->nullOnDelete();
            $table->foreignId('primary_shop_id')->nullable()->after('primary_category_id')
                ->constrained('shops')->nullOnDelete();
            $table->foreignId('primary_simple_coupon_id')->nullable()->after('primary_shop_id')
                ->constrained('simple_coupons')->nullOnDelete();
        });

        Schema::create('blog_post_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->unique(['blog_post_id', 'tag_id']);
        });

        Schema::create('blog_post_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unique(['blog_post_id', 'category_id']);
        });

        Schema::create('blog_post_shop', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->unique(['blog_post_id', 'shop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_shop');
        Schema::dropIfExists('blog_post_category');
        Schema::dropIfExists('blog_post_tag');

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('primary_simple_coupon_id');
            $table->dropConstrainedForeignId('primary_shop_id');
            $table->dropConstrainedForeignId('primary_category_id');
            $table->dropColumn([
                'is_sponsored',
                'show_promotion',
                'promo_highlights',
                'sort_order',
            ]);
        });
    }
};

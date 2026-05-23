<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('label_en', 255)->nullable()->after('label');
        });

        Schema::table('shop_products', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('name');
            $table->string('cta_url', 2048)->nullable()->after('promo_price');
        });

        Schema::table('shop_promotions', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
        });

        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->string('title', 255)->nullable()->after('rating');
            $table->json('tags')->nullable()->after('comment');
            $table->date('visit_date')->nullable()->after('tags');
            $table->unsignedInteger('helpful_count')->default(0)->after('visit_date');
        });

        Schema::create('shop_branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->string('label');
            $table->string('address')->nullable();
            $table->string('google_map_url', 2048)->nullable();
            $table->string('phone', 50)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_branches');

        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->dropColumn(['title', 'tags', 'visit_date', 'helpful_count']);
        });

        Schema::table('shop_promotions', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('shop_products', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'cta_url']);
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn('label_en');
        });
    }
};

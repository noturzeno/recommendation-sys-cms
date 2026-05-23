<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simple_coupons', function (Blueprint $table) {
            $table->string('thumbnail_image')->nullable()->after('slug');
        });

        Schema::create('category_simple_coupon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simple_coupon_id')->constrained('simple_coupons')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unique(['simple_coupon_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_simple_coupon');

        Schema::table('simple_coupons', function (Blueprint $table) {
            $table->dropColumn('thumbnail_image');
        });
    }
};

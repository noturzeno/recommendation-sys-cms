<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('blog_post_coupon');
        Schema::dropIfExists('user_coupons');
        Schema::dropIfExists('customer_coupon_assignments');
        Schema::dropIfExists('coupon_product_restrictions');
        Schema::dropIfExists('coupon_locations');
        Schema::dropIfExists('coupons');

        Schema::create('simple_coupons', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->longText('content_html');
            $table->dateTime('expires_at')->nullable();
            $table->string('status', 32)->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simple_coupons');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupon_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_id');
            $table->foreignId('shop_id')->constrained('shops')->onDelete('cascade');
            $table->timestamps();

            $table->foreign('coupon_id')->references('coupon_id')->on('coupons')->onDelete('cascade');
            $table->unique(['coupon_id', 'shop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_locations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupon_product_restrictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained('coupons', 'coupon_id')->onDelete('cascade');
            $table->unsignedBigInteger('product_id')->nullable(); // Removed foreign key to courses table (module removed)
            $table->enum('restriction_type', ['include', 'exclude']);
            $table->timestamps();
            
            // Unique constraint instead of composite primary key (since product_id can be null)
            $table->unique(['coupon_id', 'product_id'], 'coupon_product_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_product_restrictions');
    }
};

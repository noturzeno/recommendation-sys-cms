<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_coupon_assignments', function (Blueprint $table) {
            $table->id('assignment_id');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('coupon_id')->constrained('coupons', 'coupon_id')->onDelete('cascade');
            $table->date('assigned_date');
            $table->boolean('is_redeemed')->default(false)->comment('Tracks use of unique/personal codes');
            $table->timestamps();

            $table->index(['customer_id', 'coupon_id']);
            $table->index(['is_redeemed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_coupon_assignments');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id('coupon_id');
            $table->string('coupon_code')->unique();
            $table->string('coupon_name');
            $table->enum('discount_type', ['percentage', 'fixed_amount']);
            $table->decimal('discount_value', 10, 2);
            $table->enum('code_type', ['global', 'personal_unique'])->default('global');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('min_cart_subtotal', 10, 2)->nullable()->comment('Global minimum spend');
            $table->integer('max_global_uses')->nullable();
            $table->integer('max_uses_per_customer')->nullable();
            $table->boolean('is_stackable')->default(false)->comment('TRUE for combined use; FALSE for exclusive');
            $table->boolean('auto_apply_enabled')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_shop_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->timestamp('favorited_at')->useCurrent();
            $table->timestamps();

            $table->unique(['customer_id', 'shop_id'], 'csf_customer_shop_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_shop_favorites');
    }
};

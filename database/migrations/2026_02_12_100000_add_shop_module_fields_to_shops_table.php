<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('label');
            $table->text('description')->nullable()->after('address');
            $table->string('phone', 50)->nullable()->after('address');
            $table->boolean('is_recommended')->default(false)->after('is_active');
            $table->string('price_range_display', 100)->nullable()->after('rating_avg');
            $table->text('content_details')->nullable()->after('business_hours');
            $table->text('content_important_info')->nullable()->after('content_details');
            $table->text('content_activities')->nullable()->after('content_important_info');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'description',
                'phone',
                'is_recommended',
                'price_range_display',
                'content_details',
                'content_important_info',
                'content_activities',
            ]);
        });
    }
};

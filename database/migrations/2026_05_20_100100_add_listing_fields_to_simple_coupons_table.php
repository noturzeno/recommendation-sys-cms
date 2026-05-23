<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simple_coupons', function (Blueprint $table): void {
            $table->unsignedInteger('sort_order')->default(0)->after('status');
            $table->boolean('is_featured')->default(false)->after('sort_order');
            $table->unsignedInteger('hit_score')->default(0)->after('is_featured');
            $table->string('brand_name', 120)->nullable()->after('short_description');
            $table->string('cta_type', 32)->default('claim')->after('brand_name');
            $table->string('cta_label', 64)->nullable()->after('cta_type');
            $table->string('detail_url', 500)->nullable()->after('slug');

            $table->index(['status', 'sort_order']);
            $table->index(['status', 'is_featured']);
            $table->index(['status', 'hit_score']);
        });
    }

    public function down(): void
    {
        Schema::table('simple_coupons', function (Blueprint $table): void {
            $table->dropIndex(['status', 'sort_order']);
            $table->dropIndex(['status', 'is_featured']);
            $table->dropIndex(['status', 'hit_score']);
            $table->dropColumn([
                'sort_order',
                'is_featured',
                'hit_score',
                'brand_name',
                'cta_type',
                'cta_label',
                'detail_url',
            ]);
        });
    }
};

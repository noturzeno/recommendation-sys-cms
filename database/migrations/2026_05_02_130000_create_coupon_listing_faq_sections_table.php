<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupon_listing_faq_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('question');
            $table->longText('answer_html');
            $table->string('layout_mode', 32)->default('expanded_single');
            $table->json('preview_images')->nullable();
            $table->json('expanded_images')->nullable();
            $table->string('cta_label', 120)->nullable();
            $table->string('cta_url', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
            $table->index('layout_mode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_listing_faq_sections');
    }
};

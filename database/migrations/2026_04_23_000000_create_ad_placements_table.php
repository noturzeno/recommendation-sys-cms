<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_placements', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->boolean('google_enabled')->default(false);
            $table->boolean('custom_enabled')->default(false);
            $table->string('google_ad_slot')->nullable();
            $table->string('google_ad_format')->nullable();
            $table->boolean('google_full_width_responsive')->default(true);
            $table->string('custom_image_url')->nullable();
            $table->string('custom_target_url')->nullable();
            $table->string('custom_alt_text')->nullable();
            $table->text('custom_html')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_placements');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('users')->onDelete('cascade');
            $table->string('series_name_en');
            $table->string('series_name_tc');
            $table->string('slug');
            $table->text('description_en')->nullable();
            $table->text('description_tc')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->enum('status', ['active', 'inactive', 'pending'])->default('pending');
            $table->timestamps();

            // Uniqueness per vendor
            $table->unique(['vendor_id', 'slug'], 'series_vendor_slug_unique');
            $table->unique(['vendor_id', 'series_name_en'], 'series_vendor_name_en_unique');
            $table->unique(['vendor_id', 'series_name_tc'], 'series_vendor_name_tc_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};

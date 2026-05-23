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
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->string('top_banner_tablet_image_path', 2048)->nullable();
            $table->string('top_banner_mobile_image_path', 2048)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn([
                'top_banner_tablet_image_path',
                'top_banner_mobile_image_path',
            ]);
        });
    }
};

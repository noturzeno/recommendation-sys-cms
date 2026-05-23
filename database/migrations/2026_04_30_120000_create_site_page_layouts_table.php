<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_page_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 64)->unique();
            $table->string('top_banner_image_path', 2048)->nullable();
            $table->string('top_banner_link_url', 2048)->nullable();
            $table->boolean('top_banner_link_new_tab')->default(false);
            $table->string('top_banner_alt_text', 512)->nullable();
            $table->boolean('notification_bar_enabled')->default(false);
            $table->json('notification_slides')->nullable();
            $table->timestamps();
        });

        DB::table('site_page_layouts')->insert([
            'page_key' => 'home',
            'top_banner_image_path' => null,
            'top_banner_link_url' => null,
            'top_banner_link_new_tab' => false,
            'top_banner_alt_text' => null,
            'notification_bar_enabled' => false,
            'notification_slides' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_page_layouts');
    }
};

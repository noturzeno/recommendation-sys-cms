<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotion_landing_pages', function (Blueprint $table) {
            $table->string('card_image_url', 2048)->nullable()->after('meta_description');
            $table->string('card_alt_text', 512)->nullable()->after('card_image_url');
        });
    }

    public function down(): void
    {
        Schema::table('promotion_landing_pages', function (Blueprint $table) {
            $table->dropColumn(['card_image_url', 'card_alt_text']);
        });
    }
};
